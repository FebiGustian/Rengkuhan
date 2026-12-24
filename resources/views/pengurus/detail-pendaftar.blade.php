@extends('partials.mandala-layout')
@section('judul', 'Detail Pendaftar')
@section('remah', 'Detail Pendaftar')
@section('isi')
@php $bayar = $pendaftaran->pembayaran->sortByDesc('ID_Pembayaran')->first(); $v = $pendaftaran->volunteer; $k = $pendaftaran->kegiatan; @endphp
<h1 class="page-title">Detail Pendaftar</h1><p class="page-subtitle">Informasi volunteer dan kegiatan pada pendaftaran yang dipilih.</p>
<div class="dua-panel"><div class="card uraian"><h2>Data volunteer</h2><dl class="pasangan">
@foreach (['Nomor pendaftaran' => $pendaftaran->nomor(), 'Nama' => $v?->Nama, 'Nama panggilan' => $v?->Nama_Panggilan, 'Umur' => $v?->Umur ? $v->Umur.' tahun' : null, 'Jenis kelamin' => $v?->Jenis_Kelamin, 'Email' => $v?->Email, 'Nomor telepon' => $v?->No_Telpon, 'Alamat domisili' => $pendaftaran->Alamat ?: $v?->Alamat_Domisili, 'Instagram' => $v?->Instagram ? '@'.$v->Instagram : null, 'Tanggal pendaftaran' => $pendaftaran->Tanggal_Pendaftaran->format('d/m/Y'), 'Status pendaftaran' => $bayar?->Status === 'Lunas' ? 'Terdaftar' : 'Menunggu pembayaran'] as $judul => $isi)<div><dt>{{ $judul }}</dt><dd>{{ $isi ?: 'Belum diisi' }}</dd></div>@endforeach
</dl><h3>Motivasi mengikuti kegiatan</h3><p>{{ $pendaftaran->Motivasi ?: 'Tidak diisi' }}</p><h3>Pengalaman volunteer</h3><p>{{ $pendaftaran->Pengalaman ?: 'Tidak diisi' }}</p></div>
<div class="card">@if ($k)@include('partials.foto-panel', ['kegiatan' => $k])<h3 class="nama-panel">{{ $k->Nama_Kegiatan }}</h3><p class="info-panel">{{ $k->Kategori }}<br>{{ $k->Tanggal_Kegiatan->format('d/m/Y') }} • {{ $k->Lokasi ?: '-' }}<br>Kuota {{ $k->Kuota }} orang • {{ $k->pendaftaran()->count() }} pendaftar</p><p class="info-panel" style="color:#5c4b99;font-weight:700">Biaya pendaftaran Rp{{ number_format((float) ($bayar?->Nominal ?? $k->Biaya), 0, ',', '.') }}</p>@endif
@if ($bayar)<a class="btn penuh-lebar" href="{{ route('pengurus.rekap.detail', $bayar->ID_Pembayaran) }}">Lihat Detail Pembayaran</a>@endif</div></div>
<div class="baris-tombol"><a class="btn btn-kedua" href="{{ route('pengurus.laporan.pendaftar') }}">Kembali</a></div>
@endsection
