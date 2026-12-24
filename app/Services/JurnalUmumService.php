<?php

namespace App\Services;

use App\Models\Coa;
use App\Models\Pembayaran;
use App\Models\TransaksiLain;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Menyusun jurnal umum langsung dari sumbernya: pembayaran volunteer yang lunas
 * dan transaksi lain-lain yang sudah diunggah. Karena tidak disalin ke tabel lain,
 * notifikasi Midtrans yang berulang tidak bisa membuat jurnal ganda.
 */
class JurnalUmumService
{
    /** @return array{debit: ?Coa, kredit: ?Coa} */
    public function akunPembayaran(): array
    {
        $akun = Coa::whereIn('Peran', ['kas_pembayaran', 'pendapatan_pembayaran'])->get()->keyBy('Peran');

        return ['debit' => $akun->get('kas_pembayaran'), 'kredit' => $akun->get('pendapatan_pembayaran')];
    }

    /**
     * @param  array{tanggal_mulai?: ?string, tanggal_selesai?: ?string, sumber?: ?string, search?: ?string}  $filter
     * @return Collection<int, array<string, mixed>>
     */
    public function susun(array $filter = []): Collection
    {
        $sumber = $filter['sumber'] ?? null;
        $jurnal = collect();

        if ($sumber !== 'transaksi') {
            $jurnal = $jurnal->concat($this->dariPembayaran());
        }
        if ($sumber !== 'pembayaran') {
            $jurnal = $jurnal->concat($this->dariTransaksi());
        }

        $mulai = ($filter['tanggal_mulai'] ?? null) ? Carbon::parse($filter['tanggal_mulai'])->startOfDay() : null;
        $selesai = ($filter['tanggal_selesai'] ?? null) ? Carbon::parse($filter['tanggal_selesai'])->endOfDay() : null;
        $kata = mb_strtolower(trim($filter['search'] ?? ''));

        return $jurnal
            ->filter(fn (array $baris): bool => (! $mulai || $baris['tanggal']->gte($mulai))
                && (! $selesai || $baris['tanggal']->lte($selesai))
                && ($kata === '' || str_contains(mb_strtolower(implode(' ', [
                    $baris['nomor'], $baris['keterangan'], $baris['debit']->label, $baris['kredit']->label,
                ])), $kata)))
            ->sortBy([['tanggal', 'desc'], ['nomor', 'desc']])
            ->values();
    }

    private function dariPembayaran(): Collection
    {
        ['debit' => $debit, 'kredit' => $kredit] = $this->akunPembayaran();

        if (! $debit || ! $kredit) {
            return collect();
        }

        return Pembayaran::with(['pendaftaran.volunteer', 'pendaftaran.kegiatan'])
            ->where('Status', 'Lunas')->where('Nominal', '>', 0)->get()
            ->map(fn (Pembayaran $bayar): array => [
                'nomor' => 'JU-P'.str_pad((string) $bayar->ID_Pembayaran, 4, '0', STR_PAD_LEFT),
                'tanggal' => ($bayar->Waktu_Bayar ?? $bayar->pendaftaran->Tanggal_Pendaftaran)->copy()->startOfDay(),
                'sumber' => 'pembayaran',
                'keterangan' => 'Pembayaran '.($bayar->pendaftaran->volunteer?->Nama ?? 'volunteer').' untuk '.($bayar->pendaftaran->kegiatan?->Nama_Kegiatan ?? 'kegiatan'),
                'debit' => $debit,
                'kredit' => $kredit,
                'nominal' => (float) $bayar->Nominal,
                'url' => route('pengurus.detail.pendaftar', $bayar->ID_Pendaftaran),
            ]);
    }

    private function dariTransaksi(): Collection
    {
        return TransaksiLain::with(['akunDebit', 'akunKredit'])
            ->where('Status', TransaksiLain::STATUS_TERUNGGAH)
            ->whereNotNull('ID_Akun_Debit')->whereNotNull('ID_Akun_Kredit')->get()
            ->map(fn (TransaksiLain $transaksi): array => [
                'nomor' => 'JU-T'.str_pad((string) $transaksi->ID_Transaksi_Lain, 4, '0', STR_PAD_LEFT),
                'tanggal' => $transaksi->Tanggal->copy()->startOfDay(),
                'sumber' => 'transaksi',
                'keterangan' => $transaksi->Jenis.($transaksi->Deskripsi ? ': '.$transaksi->Deskripsi : ''),
                'debit' => $transaksi->akunDebit,
                'kredit' => $transaksi->akunKredit,
                'nominal' => (float) $transaksi->Nominal,
                'url' => (int) $transaksi->ID_Mandala === (int) session('auth_id')
                    ? route('pengurus.transaksi-lain.show', $transaksi->ID_Transaksi_Lain) : null,
            ]);
    }
}
