@extends('volunteer.partials.layout')
@section('judul', 'Dashboard')
@section('menu', 'dashboard')
@section('gaya')
.atas { display:grid; grid-template-columns:minmax(0,1fr) 300px; gap:16px; } .atas img { width:100%; height:100%; min-height:150px; object-fit:cover; border-radius:16px; }
.sapaan { display:flex; flex-direction:column; justify-content:center; padding:26px 28px; border-radius:16px; background:linear-gradient(115deg,#cbe5fb,#a9d5fa 55%,#ded7f4); } .sapaan h1 { margin:0 0 6px; color:#4b3780; font-size:26px; } .sapaan p { margin:0; font-size:14px; }
.angka { display:grid; grid-template-columns:repeat(3, 1fr); gap:14px; margin-top:16px; } .angka div { padding:16px 18px; border-radius:14px; background:#e8dffc; font-size:12px; font-weight:600; } .angka div:nth-child(2) { background:#d7ecff; } .angka div:nth-child(3) { background:#fff0d2; } .angka strong { display:block; margin-top:4px; color:#3b2a68; font-size:24px; }
.ig { display:grid; grid-template-columns:repeat(6, 1fr); gap:8px; } .ig img { display:block; width:100%; aspect-ratio:1; border-radius:10px; object-fit:cover; }
.tautan { display:flex; flex-wrap:wrap; gap:10px; margin-top:12px; }
@media (max-width:860px) { .atas { grid-template-columns:1fr; } .atas img { max-height:190px; } }
@media (max-width:700px) { .angka { gap:8px; } .angka div { padding:12px; font-size:11px; } .ig { grid-template-columns:repeat(3, 1fr); } }
@endsection
@section('isi')
@php $aktif = $pendaftaranList->filter(fn ($p) => $p->kegiatan && ! $p->kegiatan->sudahLewat())->sortBy(fn ($p) => $p->kegiatan->Tanggal_Kegiatan); @endphp
<div class="atas"><section class="sapaan"><h1>Halo, {{ $volunteer->Nama_Panggilan ?: $volunteer->Nama }}!</h1><p>{{ $menungguPembayaran ? 'Ada '.$menungguPembayaran.' pembayaran yang perlu kamu selesaikan.' : ($aktif->isNotEmpty() ? 'Kegiatan terdekatmu tanggal '.$aktif->first()->kegiatan->Tanggal_Kegiatan->format('d/m/Y').'.' : 'Pilih kegiatan pertamamu di bawah.') }}</p></section><img src="{{ asset('images/masuk/kutipan.webp') }}" alt="Langkah kecil kamu, berarti besar untuk mereka"></div>
<section class="angka"><div>Kegiatan diikuti<strong>{{ $totalDiikuti }}</strong></div><div>Kegiatan selesai<strong>{{ $totalSelesai }}</strong></div><div>Menunggu pembayaran<strong>{{ $menungguPembayaran }}</strong></div></section>
@if (! $volunteer->Umur || ! $volunteer->Jenis_Kelamin || ! $volunteer->Alamat_Domisili)<div class="pesan info" style="margin:16px 0 0">Data profilmu belum lengkap. <a href="{{ route('volunteer.profil') }}" style="color:#4a3975;font-weight:700">Lengkapi profil</a></div>@endif
<h2 class="judul-bagian">Kegiatan Saya</h2>
@forelse ($aktif as $p)@include('volunteer.partials.baris-terdaftar')@empty<div class="kosong">Belum ada kegiatan yang akan kamu ikuti.</div>@endforelse
<h2 class="judul-bagian">Kegiatan Tersedia <a href="{{ route('volunteer.kegiatan') }}">Lihat semua</a></h2>
@if ($kegiatanTersedia->isEmpty())<div class="kosong">Belum ada kegiatan baru saat ini.</div>@else<div class="kisi-kegiatan">@foreach ($kegiatanTersedia as $kegiatan)@include('volunteer.partials.kartu-kegiatan')@endforeach</div>@endif
<h2 class="judul-bagian">Kabar Ranah Rengkuh</h2>
<div class="ig">@for ($i = 1; $i <= 6; $i++)<img src="{{ asset('images/instagram/ig-'.$i.'.jpg') }}" alt="Dokumentasi Ranah Rengkuh {{ $i }}" loading="lazy">@endfor</div>
<div class="tautan"><a class="btn kedua" href="https://instagram.com/ranahrengkuh" target="_blank" rel="noopener noreferrer">Instagram</a><a class="btn kedua" href="https://ranahrengkuhh.my.canva.site/" target="_blank" rel="noopener noreferrer">Situs Web</a><a class="btn kedua" href="https://drive.google.com/file/d/16_KrGwKr0mpf9JGajRlDa6jLoZVFEJW_/view" target="_blank" rel="noopener noreferrer">Profil Komunitas</a></div>
@endsection
