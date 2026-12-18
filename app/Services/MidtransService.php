<?php

namespace App\Services;

use App\Mail\InvoicePembayaranMail;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class MidtransService
{
    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function clientKey(): string
    {
        return (string) config('services.midtrans.client_key', '');
    }

    public function serverKey(): string
    {
        return (string) config('services.midtrans.server_key', '');
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function snapBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    public function apiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Membuat atau mengambil Snap Token Midtrans untuk pembayaran volunteer.
     *
     * @return array{snap_token: string, order_id: string}
     */
    public function createSnapTransaction(Pembayaran $pembayaran, bool $forceNewOrder = false): array
    {
        $pembayaran->loadMissing(['pendaftaran.kegiatan', 'pendaftaran.volunteer']);

        if (
            ! $forceNewOrder
            && ! empty($pembayaran->Snap_Token)
            && ! empty($pembayaran->Order_ID)
            && in_array($pembayaran->Status, ['Menunggu', 'Menunggu Verifikasi'], true)
        ) {
            return [
                'snap_token' => $pembayaran->Snap_Token,
                'order_id' => $pembayaran->Order_ID,
            ];
        }

        $serverKey = $this->serverKey();
        if ($serverKey === '') {
            throw new RuntimeException('Midtrans Server Key belum dikonfigurasi pada file .env.');
        }

        $grossAmount = (int) round((float) $pembayaran->Nominal);
        if ($grossAmount < 1) {
            throw new RuntimeException('Nominal pembayaran harus lebih dari Rp0 untuk diproses via Midtrans.');
        }

        $pendaftaran = $pembayaran->pendaftaran;
        $kegiatan = $pendaftaran?->kegiatan;
        $volunteer = $pendaftaran?->volunteer;

        $orderId = sprintf(
            'AKSIARA-%d-%s-%s',
            $pembayaran->ID_Pembayaran,
            now()->format('YmdHis'),
            Str::upper(Str::random(4))
        );

        $itemName = Str::limit(
            $kegiatan?->Nama_Kegiatan ?: 'Kontribusi Volunteer Aksiara',
            50,
            ''
        );

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => [
                [
                    'id' => 'KEG-'.($kegiatan?->ID_Kegiatan ?? $pembayaran->ID_Pendaftaran),
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => $itemName,
                ],
            ],
            'customer_details' => [
                'first_name' => Str::limit($volunteer?->Nama ?: 'Volunteer Aksiara', 50, ''),
                'email' => $volunteer?->Email ?: 'volunteer@aksiara.id',
                'phone' => $volunteer?->No_Telpon ?: '08123456789',
            ],
            'callbacks' => [
                'finish' => route('volunteer.pembayaran.cek-status', $pembayaran->ID_Pembayaran),
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->connectTimeout(5)
            ->timeout(15)
            ->post($this->snapBaseUrl().'/transactions', $payload);

        if ($response->failed()) {
            $body = $response->json();
            $errorMessages = is_array($body['error_messages'] ?? null)
                ? implode(' ', $body['error_messages'])
                : ($body['status_message'] ?? $response->body());

            throw new RuntimeException('Gagal membuat sesi Midtrans Snap: '.$errorMessages);
        }

        $token = (string) $response->json('token', '');
        if ($token === '') {
            throw new RuntimeException('Midtrans tidak mengembalikan Snap Token.');
        }

        $pembayaran->update([
            'Order_ID' => $orderId,
            'Snap_Token' => $token,
            'Status' => 'Menunggu',
        ]);

        return [
            'snap_token' => $token,
            'order_id' => $orderId,
        ];
    }

    /**
     * Mengecek status transaksi langsung ke Midtrans Status API.
     *
     * @return array<string, mixed>
     */
    public function getTransactionStatus(string $orderId): array
    {
        $serverKey = $this->serverKey();
        if ($serverKey === '') {
            throw new RuntimeException('Midtrans Server Key belum dikonfigurasi.');
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(15)
            ->retry([150, 400], 0, function (Throwable $exception): bool {
                return $exception instanceof ConnectionException
                    || ($exception instanceof RequestException
                        && ($exception->response->serverError() || $exception->response->status() === 429));
            })
            ->get($this->apiBaseUrl().'/'.urlencode($orderId).'/status');

        if ($response->status() === 404 || (string) $response->json('status_code') === '404') {
            return [
                'status_code' => '404',
                'transaction_status' => 'not_selected',
                'status_message' => 'Pembayaran belum dipilih atau belum diproses di popup Midtrans.',
            ];
        }

        if ($response->failed()) {
            $message = (string) ($response->json('status_message') ?? $response->body());

            throw new RuntimeException('Gagal memeriksa status ke Midtrans: '.$message);
        }

        return (array) $response->json();
    }

    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey());

        return hash_equals($expectedSignature, $signatureKey);
    }

    /**
     * Sinkronisasi data pembayaran lokal dari payload respons/webhook Midtrans.
     *
     * @param  array<string, mixed>  $payload
     */
    public function syncFromMidtransPayload(Pembayaran $pembayaran, array $payload): Pembayaran
    {
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');

        if ($transactionStatus === '' || $transactionStatus === 'not_selected') {
            return $pembayaran;
        }

        $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');
        $mappedStatus = $this->mapTransactionStatus($transactionStatus, $fraudStatus);

        $updates = [
            'Status' => $mappedStatus,
        ];

        if (! empty($payload['transaction_id'])) {
            $updates['Midtrans_Transaction_ID'] = Str::limit((string) $payload['transaction_id'], 100, '');
        }

        $formattedMethod = $this->formatPaymentMethod($payload);
        if ($formattedMethod !== null) {
            $updates['Metode_Pembayaran'] = $formattedMethod;
        }

        if ($mappedStatus === 'Lunas' && $pembayaran->Waktu_Bayar === null) {
            $updates['Waktu_Bayar'] = ! empty($payload['settlement_time'])
                ? Carbon::parse((string) $payload['settlement_time'])
                : now();
        }

        $previousStatus = $pembayaran->Status;
        $pembayaran->loadMissing(['pendaftaran.kegiatan', 'pendaftaran.volunteer']);

        DB::transaction(function () use ($pembayaran, $updates): void {
            $pembayaran->update($updates);
            $this->ensureMandalaPaymentNotification($pembayaran);
        });

        $pembayaran->refresh();

        if ($previousStatus !== 'Lunas' && $pembayaran->Status === 'Lunas') {
            $this->sendInvoiceEmail($pembayaran);
        }

        return $pembayaran;
    }

    public function sendInvoiceEmail(Pembayaran $pembayaran): void
    {
        $pembayaran->loadMissing(['pendaftaran.kegiatan', 'pendaftaran.volunteer']);
        $email = $pembayaran->pendaftaran?->volunteer?->Email;

        if (! $email) {
            return;
        }

        try {
            Mail::to($email)->send(new InvoicePembayaranMail($pembayaran));
        } catch (Throwable $e) {
            report($e);
        }
    }

    public function ensureMandalaPaymentNotification(Pembayaran $pembayaran): void
    {
        $pembayaran->loadMissing(['pendaftaran.kegiatan', 'pendaftaran.volunteer']);

        if ($pembayaran->Status !== 'Lunas' || (float) $pembayaran->Nominal <= 0) {
            return;
        }

        $idMandala = $pembayaran->pendaftaran?->kegiatan?->ID_Mandala;
        if (! $idMandala) {
            return;
        }

        Notifikasi::firstOrCreate(
            [
                'Penerima_Tipe' => 'mandala',
                'Penerima_ID' => $idMandala,
                'Kunci_Unik' => 'pembayaran-'.$pembayaran->ID_Pembayaran,
            ],
            [
                'Judul' => 'Pembayaran volunteer berhasil',
                'Pesan' => ($pembayaran->pendaftaran?->volunteer?->Nama ?? 'Volunteer').' telah menyelesaikan pembayaran.',
                'URL' => route('pengurus.rekap.pembayaran', [], false),
            ]
        );
    }

    public function mapTransactionStatus(string $transactionStatus, string $fraudStatus = 'accept'): string
    {
        return match ($transactionStatus) {
            'capture' => $fraudStatus === 'challenge' ? 'Menunggu Verifikasi' : 'Lunas',
            'settlement' => 'Lunas',
            'pending' => 'Menunggu',
            'expire' => 'Kadaluarsa',
            'deny', 'cancel' => 'Gagal',
            default => 'Menunggu',
        };
    }

    /**
     * Memformat tipe pembayaran Midtrans agar ringkas dan muat pada kolom database.
     *
     * @param  array<string, mixed>  $payload
     */
    protected function formatPaymentMethod(array $payload): ?string
    {
        $paymentType = (string) ($payload['payment_type'] ?? '');
        if ($paymentType === '') {
            return null;
        }

        if ($paymentType === 'bank_transfer') {
            if (! empty($payload['permata_va_number'])) {
                return 'VA Permata';
            }

            $bank = strtoupper((string) ($payload['va_numbers'][0]['bank'] ?? ''));

            return $bank !== '' ? Str::limit('VA '.$bank, 50, '') : 'Virtual Account';
        }

        $mapped = match ($paymentType) {
            'qris' => 'QRIS',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'echannel' => 'Mandiri Bill',
            'credit_card' => 'Kartu Kredit',
            'bca_klikpay' => 'BCA KlikPay',
            'cstore' => ucfirst((string) ($payload['store'] ?? 'Gerai Retail')),
            'akulaku' => 'Akulaku',
            'kredivo' => 'Kredivo',
            default => Str::upper(str_replace('_', ' ', $paymentType)),
        };

        return Str::limit($mapped, 50, '');
    }
}
