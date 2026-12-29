@extends('volunteer.partials.layout')
@section('judul', 'Pembayaran')
@section('menu', 'pembayaran')
@section('gaya')
.alur { margin:22px 0 0; padding:18px 18px 18px 38px; border-radius:14px; background:#fff; font-size:13px; line-height:1.9; }
@endsection
@section('isi')
<h1 class="page-title">Pembayaran</h1><p class="page-subtitle">Tagihan kegiatan yang belum lunas.</p>
@forelse ($tagihanList as $t)
<div class="baris-kegiatan"><div><strong>{{ $t->pendaftaran->kegiatan?->Nama_Kegiatan }}</strong><small>{{ $t->pendaftaran->nomor() }} · Tanggal kegiatan {{ $t->pendaftaran->kegiatan?->Tanggal_Kegiatan->format('d/m/Y') }}</small>@unless ($t->bisaDibayar())<small class="catatan-lewat">Kedaluwarsa karena sudah lewat tanggal kegiatan.</small>@endunless</div><strong style="margin:0">Rp{{ number_format((float) $t->Nominal, 0, ',', '.') }}</strong>@if ($t->bisaDibayar())<span class="label kuning">Menunggu pembayaran</span><a class="btn" href="{{ route('volunteer.pembayaran.instruksi', $t->ID_Pembayaran) }}">Bayar</a>@else<span class="label merah">Kedaluwarsa</span><button class="btn" type="button" disabled title="Kegiatan sudah lewat, jadi tagihan ini tidak bisa dibayar lagi.">Bayar</button>@endif</div>
@empty<div class="kosong">Tidak ada tagihan yang perlu dibayar. <a href="{{ route('volunteer.kegiatan') }}" style="color:#5d4692;font-weight:700">Lihat kegiatan</a></div>@endforelse
@if ($jumlahLunas)<p style="font-size:13px"><a href="{{ route('volunteer.riwayat.pembayaran') }}" style="color:#5d4692;font-weight:700">Lihat {{ $jumlahLunas }} pembayaran yang sudah lunas</a></p>@endif
<h2 class="judul-bagian">Cara membayar</h2><ol class="alur" style="margin-top:0"><li>Tekan Bayar pada tagihan, lalu tekan Pilih metode pembayaran.</li><li>Pilih QRIS, transfer bank, atau metode lain, lalu selesaikan pembayarannya.</li><li>Tekan Cek status pembayaran. Setelah lunas, status kegiatanmu berubah menjadi Terdaftar.</li></ol>
@endsection
