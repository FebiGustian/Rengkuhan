@extends('partials.mandala-layout')
@section('judul', 'Detail Pembayaran')
@section('remah', 'Detail Pembayaran')
@section('isi')
@php $p = $pembayaran->pendaftaran; @endphp
<h1 class="page-title">Detail Pembayaran</h1><p class="page-subtitle">Data transaksi dan status pembayaran pendaftaran kegiatan.</p>
<div class="dua-panel"><div class="card"><h2>Transaksi pembayaran</h2><dl class="pasangan">
@foreach (['Nomor transaksi' => $pembayaran->nomor(), 'Nomor pendaftaran' => $p?->nomor(), 'Nama volunteer' => $p?->volunteer?->Nama, 'Email' => $p?->volunteer?->Email, 'Kegiatan' => $p?->kegiatan?->Nama_Kegiatan, 'Tanggal kegiatan' => $p?->kegiatan?->Tanggal_Kegiatan?->format('d/m/Y'), 'Lokasi' => $p?->kegiatan?->Lokasi, 'Tanggal pembayaran' => $pembayaran->tanggalBayar(), 'Metode pembayaran' => $pembayaran->Metode_Pembayaran, 'ID transaksi Midtrans' => $pembayaran->Order_ID] as $judul => $isi)<div><dt>{{ $judul }}</dt><dd>{{ $isi ?: '-' }}</dd></div>@endforeach
</dl></div>
<div class="card"><p class="info-panel">Status pembayaran</p><h3 class="nama-panel">{{ $pembayaran->statusTampil() }}</h3><div class="kotak-ungu">Total pembayaran<strong>Rp{{ number_format((float) $pembayaran->Nominal, 0, ',', '.') }}</strong></div><a class="btn btn-kedua penuh-lebar" href="{{ route('pengurus.detail.pendaftar', $pembayaran->ID_Pendaftaran) }}">Lihat Detail Pendaftar</a></div></div>
<div class="baris-tombol"><a class="btn btn-kedua" href="{{ route('pengurus.rekap.pembayaran') }}">Kembali</a></div>
@endsection
