@extends('partials.mandala-layout')
@section('judul', 'Detail Volunteer')
@section('remah', 'Detail Volunteer')
@section('gaya')
.panel-volunteer { display:grid; grid-template-columns:minmax(230px, 1fr) minmax(0, 1.9fr); gap:18px; align-items:start; } .panel-volunteer .card { margin:0; }
.profil dt { color:#706987; font-size:12.5px; } .profil dd { margin:2px 0 14px; color:#241c45; font:500 14px Poppins, sans-serif; overflow-wrap:anywhere; } .profil dd:last-child { margin-bottom:0; }
@media (max-width:900px) { .panel-volunteer { grid-template-columns:1fr; } }
@endsection
@section('isi')
<h1 class="page-title">Detail Volunteer</h1><p class="page-subtitle">Tinjau profil dan kegiatan yang pernah didaftarkan oleh volunteer.</p>
<div class="panel-volunteer"><div class="card"><h2>Profil volunteer</h2><dl class="profil" style="margin:0">
@foreach (['Nama' => $volunteer->Nama, 'Nama panggilan' => $volunteer->Nama_Panggilan, 'Umur' => $volunteer->Umur ? $volunteer->Umur.' tahun' : null, 'Jenis kelamin' => $volunteer->Jenis_Kelamin, 'Email' => $volunteer->Email, 'Nomor telepon' => $volunteer->No_Telpon, 'Alamat domisili' => $volunteer->Alamat_Domisili, 'Instagram' => $volunteer->Instagram ? '@'.$volunteer->Instagram : null, 'Status volunteer' => $volunteer->pendaftaran->isNotEmpty() ? 'Aktif' : 'Nonaktif', 'Kegiatan diikuti' => (string) $volunteer->pendaftaran->count()] as $judul => $isi)<dt>{{ $judul }}</dt><dd>{{ filled($isi) ? $isi : 'Belum diisi' }}</dd>@endforeach
</dl></div><div class="card"><h2>Kegiatan yang didaftarkan</h2>
@forelse ($volunteer->pendaftaran as $p)
@php $bayar = $p->pembayaran->sortByDesc('ID_Pembayaran')->first(); @endphp
<div class="kotak-ungu"><h3 class="nama-panel" style="font-size:15px !important;margin-bottom:8px">{{ $p->kegiatan?->Nama_Kegiatan ?? '-' }}</h3>{{ $p->kegiatan?->Tanggal_Kegiatan?->format('d/m/Y') }} • {{ $p->kegiatan?->Lokasi ?: '-' }}
<dl class="pasangan" style="margin-top:8px"><div><dt>Tanggal daftar</dt><dd>{{ $p->Tanggal_Pendaftaran->format('d/m/Y') }}</dd></div><div><dt>Status pembayaran</dt><dd>{{ $bayar?->statusTampil() ?? 'Belum ada tagihan' }}</dd></div></dl><a style="color:#5c4b99;font-weight:700" href="{{ route('pengurus.detail.pendaftar', $p->ID_Pendaftaran) }}">Lihat formulir pendaftaran</a></div>
@empty<p class="info-panel">Volunteer ini belum mendaftar kegiatan.</p>@endforelse
<a class="btn penuh-lebar" href="{{ route('pengurus.laporan.pendaftar', ['nama_volunteer' => $volunteer->Email]) }}">Lihat Laporan Pendaftar</a></div></div>
<div class="baris-tombol"><a class="btn btn-kedua" href="{{ route('pengurus.volunteer.index') }}">Kembali</a></div>
@endsection
