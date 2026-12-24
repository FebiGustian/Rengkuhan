@extends('partials.mandala-layout')
@section('judul', 'Rekap Pembayaran')
@section('remah', 'Rekap Pembayaran')
@section('isi')
<h1 class="page-title">Rekap Pembayaran</h1><p class="page-subtitle">Pantau transaksi, penerimaan, dan pembayaran yang masih menunggu.</p>
<div class="angka-putih"><div>Total transaksi<strong>{{ $jumlahTransaksi }}</strong></div><div>Total penerimaan<strong>Rp{{ number_format((float) $totalDiterima, 0, ',', '.') }}</strong></div><div>Berhasil<strong>{{ $jumlahLunas }}</strong></div><div>Belum lunas<strong>{{ $jumlahTransaksi - $jumlahLunas }}</strong></div></div>
<div class="card"><form method="GET" action="{{ route('pengurus.rekap.pembayaran') }}" class="filter-form">
    <div class="field"><label for="search">Pencarian</label><input class="input" id="search" type="search" name="search" value="{{ $filter['search'] ?? '' }}" placeholder="Nama volunteer atau kegiatan"></div>
    <div class="field"><label for="kegiatan_id">Kegiatan</label><select class="input" id="kegiatan_id" name="kegiatan_id"><option value="">Semua kegiatan</option>@foreach ($kegiatanList as $k)<option value="{{ $k->ID_Kegiatan }}" @selected(($filter['kegiatan_id'] ?? '') == $k->ID_Kegiatan)>{{ $k->Nama_Kegiatan }}</option>@endforeach</select></div>
    <div class="field"><label for="status">Status pembayaran</label><select class="input" id="status" name="status"><option value="">Semua status</option>@foreach (['Lunas' => 'Lunas', 'Menunggu' => 'Menunggu', 'Gagal' => 'Gagal', 'Kadaluarsa' => 'Kedaluwarsa'] as $nilai => $teks)<option value="{{ $nilai }}" @selected(($filter['status'] ?? '') === $nilai)>{{ $teks }}</option>@endforeach</select></div>
    <div class="field"><label for="metode">Metode</label><select class="input" id="metode" name="metode"><option value="">Semua metode</option>@foreach ($metodeList as $m)<option value="{{ $m }}" @selected(($filter['metode'] ?? '') === $m)>{{ $m }}</option>@endforeach</select></div>
    <div class="field"><label for="tanggal_mulai">Dibayar dari</label><input class="input" id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ $filter['tanggal_mulai'] ?? '' }}"></div>
    <div class="field"><label for="tanggal_selesai">Dibayar sampai</label><input class="input" id="tanggal_selesai" type="date" name="tanggal_selesai" value="{{ $filter['tanggal_selesai'] ?? '' }}"></div>
    <div class="aksi-form"><button class="btn">Terapkan Filter</button><a class="btn btn-kedua" href="{{ route('pengurus.rekap.pembayaran') }}">Reset</a></div>
</form></div>
<div class="card"><div class="table-wrap"><table class="data"><thead><tr><th>Nomor Transaksi</th><th>Volunteer</th><th>Kegiatan</th><th>Tanggal Bayar</th><th>Metode</th><th class="kanan">Nominal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse ($pembayaranList as $b)
<tr><td style="white-space:nowrap"><strong>{{ $b->nomor() }}</strong></td><td>{{ $b->pendaftaran?->volunteer?->Nama ?? '-' }}</td><td>{{ $b->pendaftaran?->kegiatan?->Nama_Kegiatan ?? '-' }}</td><td>{{ $b->tanggalBayar() }}</td><td>{{ $b->Metode_Pembayaran ?: '-' }}</td><td class="kanan">Rp{{ number_format((float) $b->Nominal, 0, ',', '.') }}</td><td><span class="label {{ $b->Status === 'Lunas' ? 'label-hijau' : (in_array($b->Status, ['Gagal', 'Kadaluarsa'], true) ? 'label-merah' : 'label-kuning') }}">{{ $b->statusTampil() }}</span></td><td><a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.rekap.detail', $b->ID_Pembayaran) }}">Detail</a></td></tr>
@empty<tr><td colspan="8" class="kosong">Tidak ada pembayaran yang cocok dengan filter ini.</td></tr>@endforelse
</tbody></table></div>{{ $pembayaranList->links() }}<p class="bantuan">Kegiatan gratis tidak dihitung sebagai transaksi pembayaran.</p></div>
@endsection
