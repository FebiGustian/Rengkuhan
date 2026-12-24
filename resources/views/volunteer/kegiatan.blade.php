@extends('volunteer.partials.layout')
@section('judul', 'Kegiatan')
@section('menu', 'kegiatan')
@section('gaya')
.banner { margin-bottom:22px; padding:34px 30px 24px; border-radius:16px; background:#a9d2fb url('{{ asset('images/masuk/banner-kegiatan.webp') }}') right center/cover; }
.banner .page-title { color:#5b4796; font-size:34px; } .banner .page-subtitle { max-width:380px; color:#3f3570; font-size:14px; font-weight:600; line-height:1.5; }
.banner .saring { max-width:680px; margin:0; padding:10px; background:#ffffffd9; }
@media (max-width:860px) { .banner { padding:22px 16px 16px; background-position:78% center; } .banner .page-subtitle { max-width:62%; } }
.saring { display:grid; grid-template-columns:2fr 1fr auto auto; gap:10px; margin-bottom:20px; padding:16px; border-radius:14px; background:#fff; }
.saring input, .saring select { width:100%; min-height:42px; padding:9px 12px; border:1px solid #d5cde8; border-radius:9px; background:#fff; color:#43396d; font:inherit; font-size:13px; }
@media (max-width:700px) { .saring { grid-template-columns:1fr 1fr; } .saring input, .saring select { grid-column:1 / -1; } }
@endsection
@section('isi')
<section class="banner"><h1 class="page-title">Kegiatan</h1><p class="page-subtitle">Temukan kegiatan yang sesuai dengan minat dan kontribusimu.</p>
<form class="saring" method="GET" action="{{ route('volunteer.kegiatan') }}"><input type="search" name="search" value="{{ $search }}" placeholder="Cari nama kegiatan" aria-label="Cari kegiatan"><select name="kategori" aria-label="Program"><option value="all">Semua program</option>@foreach ($kategoriList as $k)<option value="{{ $k }}" @selected($selectedCategory === $k)>{{ $k }}</option>@endforeach</select><button class="btn">Terapkan Filter</button><a class="btn kedua" href="{{ route('volunteer.kegiatan') }}">Reset</a></form></section>
<h2 class="judul-bagian">Kegiatan Tersedia <span>{{ $kegiatanTersedia->total() }} kegiatan</span></h2>
@if ($kegiatanTersedia->isEmpty())<div class="kosong">Belum ada kegiatan baru yang cocok. Kegiatan yang sudah kamu daftarkan ada di bagian bawah.</div>
@else<div class="kisi-kegiatan">@foreach ($kegiatanTersedia as $kegiatan)@include('volunteer.partials.kartu-kegiatan')@endforeach</div>{{ $kegiatanTersedia->links() }}@endif
<h2 class="judul-bagian">Sudah Terdaftar <span>{{ $pendaftaranList->count() }} kegiatan</span></h2>
@forelse ($pendaftaranList as $p)@include('volunteer.partials.baris-terdaftar')@empty<div class="kosong">Kamu belum mendaftar kegiatan apa pun.</div>@endforelse
@endsection
