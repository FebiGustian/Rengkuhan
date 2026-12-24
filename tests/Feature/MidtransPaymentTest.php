<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\Mandala;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Volunteer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.midtrans.merchant_id' => 'M068541392',
            'services.midtrans.client_key' => 'SB-Mid-client-test-key',
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.is_production' => false,
        ]);
    }

    /**
     * @return array{volunteer: Volunteer, kegiatan: Kegiatan, pendaftaran: Pendaftaran, pembayaran: Pembayaran}
     */
    protected function seedPaymentRecord(float $biaya = 50000, ?string $orderId = null, string $status = 'Menunggu'): array
    {
        $mandala = Mandala::create([
            'Nama' => 'Pengurus Mandala',
            'Email' => 'mandala-'.uniqid().'@aksiara.id',
            'Password' => Hash::make('password123'),
            'Jabatan' => 'Ketua',
            'No_Telpon' => '081234567890',
        ]);

        $volunteer = Volunteer::create([
            'Nama' => 'Budi Santoso',
            'Email' => 'budi-'.uniqid().'@aksiara.id',
            'Password' => Hash::make('password123'),
            'No_Telpon' => '081298765432',
        ]);

        $kegiatan = Kegiatan::create([
            'ID_Mandala' => $mandala->ID_Mandala,
            'Nama_Kegiatan' => 'Kelas Literasi Anak Pesisir',
            'Kategori' => 'Pendidikan',
            'Tanggal_Kegiatan' => now()->addDays(7)->toDateString(),
            'Lokasi' => 'Semarang',
            'Kuota' => 30,
            'Biaya' => $biaya,
            'Deskripsi' => 'Mengajar membaca dan menulis.',
        ]);

        $pendaftaran = Pendaftaran::create([
            'ID_Volunteer' => $volunteer->ID_Volunteer,
            'ID_Kegiatan' => $kegiatan->ID_Kegiatan,
            'Tanggal_Pendaftaran' => now()->toDateString(),
            'Alamat' => 'Jl. Pemuda No. 10, Semarang',
            'Motivasi' => 'Ingin berbagi ilmu.',
        ]);

        $pembayaran = Pembayaran::create([
            'ID_Pendaftaran' => $pendaftaran->ID_Pendaftaran,
            'Order_ID' => $orderId,
            'Nominal' => $biaya,
            'Metode_Pembayaran' => 'Midtrans Snap',
            'Status' => $status,
        ]);

        return [
            'volunteer' => $volunteer,
            'kegiatan' => $kegiatan,
            'pendaftaran' => $pendaftaran,
            'pembayaran' => $pembayaran,
        ];
    }

    protected function volunteerSession(Volunteer $volunteer): array
    {
        return [
            'auth_role' => 'volunteer',
            'auth_id' => $volunteer->ID_Volunteer,
            'auth_name' => $volunteer->Nama,
            'auth_email' => $volunteer->Email,
            'auth_jabatan' => 'Volunteer',
        ];
    }

    public function test_volunteer_registration_generates_midtrans_snap_token(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-sandbox-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-sandbox-123',
            ], 201),
        ]);

        $mandala = Mandala::create([
            'Nama' => 'Pengurus',
            'Email' => 'pengurus@aksiara.id',
            'Password' => Hash::make('password123'),
            'Jabatan' => 'Koordinator',
            'No_Telpon' => '081111111111',
        ]);

        $volunteer = Volunteer::create([
            'Nama' => 'Siti Aminah',
            'Email' => 'siti@aksiara.id',
            'Password' => Hash::make('password123'),
            'No_Telpon' => '081222222222',
        ]);

        $kegiatan = Kegiatan::create([
            'ID_Mandala' => $mandala->ID_Mandala,
            'Nama_Kegiatan' => 'Tanam Bakau Mangrove',
            'Kategori' => 'Lingkungan',
            'Tanggal_Kegiatan' => now()->addDays(10)->toDateString(),
            'Lokasi' => 'Kendal',
            'Kuota' => 25,
            'Biaya' => 75000,
        ]);

        $response = $this->withSession($this->volunteerSession($volunteer))
            ->post(route('volunteer.kegiatan.daftar.submit', $kegiatan->ID_Kegiatan), [
                'nama' => 'Siti Aminah',
                'nama_panggilan' => 'Sapa',
                'umur' => 21,
                'jenis_kelamin' => 'Perempuan',
                'no_telpon' => '081222222222',
                'alamat' => 'Semarang Barat',
                'motivasi' => 'Peduli lingkungan pesisir.',
            ]);

        $pembayaran = Pembayaran::firstOrFail();

        $response->assertRedirect(route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran));

        $pageResponse = $this->withSession($this->volunteerSession($volunteer))
            ->get(route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran));

        $pageResponse->assertOk();
        $pageResponse->assertSee('snap-token-sandbox-123');
        $pageResponse->assertSee('https://app.sandbox.midtrans.com/snap/snap.js', false);

        $pembayaran->refresh();
        $this->assertNotNull($pembayaran->Order_ID);
        $this->assertSame('snap-token-sandbox-123', $pembayaran->Snap_Token);
    }

    public function test_free_activity_marks_pembayaran_lunas_without_calling_midtrans(): void
    {
        Http::fake();

        $mandala = Mandala::create([
            'Nama' => 'Pengurus',
            'Email' => 'pengurus-free@aksiara.id',
            'Password' => Hash::make('password123'),
            'Jabatan' => 'Koordinator',
            'No_Telpon' => '081111111111',
        ]);

        $volunteer = Volunteer::create([
            'Nama' => 'Andi Wijaya',
            'Email' => 'andi@aksiara.id',
            'Password' => Hash::make('password123'),
            'No_Telpon' => '081333333333',
        ]);

        $kegiatan = Kegiatan::create([
            'ID_Mandala' => $mandala->ID_Mandala,
            'Nama_Kegiatan' => 'Bersih Pantai Gratis',
            'Kategori' => 'Lingkungan',
            'Tanggal_Kegiatan' => now()->addDays(5)->toDateString(),
            'Lokasi' => 'Marina',
            'Kuota' => 50,
            'Biaya' => 0,
        ]);

        $response = $this->withSession($this->volunteerSession($volunteer))
            ->post(route('volunteer.kegiatan.daftar.submit', $kegiatan->ID_Kegiatan), [
                'nama' => 'Andi Wijaya',
                'nama_panggilan' => 'Sapa',
                'umur' => 21,
                'jenis_kelamin' => 'Perempuan',
                'no_telpon' => '081333333333',
                'alamat' => 'Semarang Utara',
                'motivasi' => 'Ingin berkontribusi.',
            ]);

        $pembayaran = Pembayaran::firstOrFail();

        $response->assertRedirect(route('volunteer.pembayaran.sukses', $pembayaran->ID_Pembayaran));
        $this->assertSame('Lunas', $pembayaran->Status);
        $this->assertSame('Gratis', $pembayaran->Metode_Pembayaran);
        $this->assertNotNull($pembayaran->Waktu_Bayar);
        Http::assertNothingSent();
    }

    public function test_cek_status_pembayaran_syncs_settlement_from_midtrans(): void
    {
        $orderId = 'AKSIARA-10-20261203010000-ABCD';
        $data = $this->seedPaymentRecord(50000, $orderId);

        Http::fake([
            "https://api.sandbox.midtrans.com/v2/{$orderId}/status" => Http::response([
                'status_code' => '200',
                'transaction_id' => 'mid-tx-998877',
                'order_id' => $orderId,
                'gross_amount' => '50000.00',
                'payment_type' => 'qris',
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
                'settlement_time' => '2026-12-03 01:05:00',
            ], 200),
        ]);

        $response = $this->withSession($this->volunteerSession($data['volunteer']))
            ->post(route('volunteer.pembayaran.cek-status', $data['pembayaran']->ID_Pembayaran));

        $response->assertRedirect(route('volunteer.pembayaran.sukses', $data['pembayaran']->ID_Pembayaran));

        $data['pembayaran']->refresh();
        $this->assertSame('Lunas', $data['pembayaran']->Status);
        $this->assertSame('QRIS', $data['pembayaran']->Metode_Pembayaran);
        $this->assertSame('mid-tx-998877', $data['pembayaran']->Midtrans_Transaction_ID);
        $this->assertNotNull($data['pembayaran']->Waktu_Bayar);
    }

    public function test_sync_status_json_updates_virtual_account_pending_method(): void
    {
        $orderId = 'AKSIARA-20-20261203010000-EFGH';
        $data = $this->seedPaymentRecord(50000, $orderId);

        Http::fake([
            "https://api.sandbox.midtrans.com/v2/{$orderId}/status" => Http::response([
                'status_code' => '201',
                'transaction_id' => 'mid-tx-va-123',
                'order_id' => $orderId,
                'gross_amount' => '50000.00',
                'payment_type' => 'bank_transfer',
                'va_numbers' => [
                    ['bank' => 'bca', 'va_number' => '1234567890'],
                ],
                'transaction_status' => 'pending',
                'fraud_status' => 'accept',
            ], 200),
        ]);

        $response = $this->withSession($this->volunteerSession($data['volunteer']))
            ->postJson(route('volunteer.pembayaran.sync-status', $data['pembayaran']->ID_Pembayaran));

        $response->assertOk()->assertJson([
            'status' => 'Menunggu',
            'metode' => 'VA BCA',
        ]);

        $data['pembayaran']->refresh();
        $this->assertSame('VA BCA', $data['pembayaran']->Metode_Pembayaran);
        $this->assertSame('Menunggu', $data['pembayaran']->Status);
    }

    public function test_midtrans_webhook_validates_signature_and_updates_status(): void
    {
        $orderId = 'AKSIARA-30-20261203010000-IJKL';
        $data = $this->seedPaymentRecord(50000, $orderId);

        $invalidPayload = [
            'order_id' => $orderId,
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'settlement',
        ];

        $this->postJson(route('midtrans.notification'), $invalidPayload)
            ->assertForbidden();

        $validSignature = hash('sha512', $orderId.'200'.'50000.00'.'SB-Mid-server-test-key');

        $validPayload = [
            'order_id' => $orderId,
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'signature_key' => $validSignature,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'gopay',
            'transaction_id' => 'gopay-tx-777',
        ];

        $this->postJson(route('midtrans.notification'), $validPayload)
            ->assertOk()
            ->assertJson([
                'order_id' => $orderId,
                'status' => 'Lunas',
            ]);

        $data['pembayaran']->refresh();
        $this->assertSame('Lunas', $data['pembayaran']->Status);
        $this->assertSame('GoPay', $data['pembayaran']->Metode_Pembayaran);
        $this->assertSame('gopay-tx-777', $data['pembayaran']->Midtrans_Transaction_ID);
    }

    public function test_regenerasi_snap_replaces_expired_order(): void
    {
        $oldOrderId = 'AKSIARA-40-OLD';
        $data = $this->seedPaymentRecord(50000, $oldOrderId, 'Kadaluarsa');

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'new-snap-token-456',
            ], 201),
        ]);

        $response = $this->withSession($this->volunteerSession($data['volunteer']))
            ->post(route('volunteer.pembayaran.regenerasi-snap', $data['pembayaran']->ID_Pembayaran));

        $response->assertRedirect(route('volunteer.pembayaran.instruksi', $data['pembayaran']->ID_Pembayaran));

        $data['pembayaran']->refresh();
        $this->assertNotSame($oldOrderId, $data['pembayaran']->Order_ID);
        $this->assertSame('new-snap-token-456', $data['pembayaran']->Snap_Token);
        $this->assertSame('Menunggu', $data['pembayaran']->Status);
    }

    public function test_volunteer_cannot_access_other_volunteers_pembayaran(): void
    {
        $data = $this->seedPaymentRecord(50000, 'AKSIARA-50-OTHER');

        $otherVolunteer = Volunteer::create([
            'Nama' => 'Orang Lain',
            'Email' => 'lain@aksiara.id',
            'Password' => Hash::make('password123'),
            'No_Telpon' => '089999999999',
        ]);

        $this->withSession($this->volunteerSession($otherVolunteer))
            ->get(route('volunteer.pembayaran.instruksi', $data['pembayaran']->ID_Pembayaran))
            ->assertNotFound();
    }

    public function test_cek_status_handles_midtrans_200_with_404_status_code_gracefully(): void
    {
        $orderId = 'AKSIARA-60-NOT-SELECTED';
        $data = $this->seedPaymentRecord(50000, $orderId);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/'.$orderId.'/status' => Http::response([
                'status_code' => '404',
                'status_message' => "Transaction doesn't exist.",
            ], 200),
        ]);

        $response = $this->withSession($this->volunteerSession($data['volunteer']))
            ->post(route('volunteer.pembayaran.cek-status', $data['pembayaran']->ID_Pembayaran));

        $response->assertRedirect(route('volunteer.pembayaran.instruksi', $data['pembayaran']->ID_Pembayaran));
        $response->assertSessionHas('info');
        $this->assertSame('Menunggu', $data['pembayaran']->refresh()->Status);
    }
}
