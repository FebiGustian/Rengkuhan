@extends('partials.masuk-layout')
@section('judul', 'Daftar '.$roleLabel)
@section('sambutan')Yuk,<br>kita mulai! @endsection
@section('kelas-kotak', 'ada-tokoh')
@php
$orang = '<circle cx="12" cy="7" r="5"/><path d="M2 22c0-6 4-9 10-9s10 3 10 9z"/>';
$kunci = '<path d="M7 6a6 6 0 1 0 5.7 8H15v3h3v-3h4v-4h-9.3A6 6 0 0 0 7 6zm0 4a2 2 0 1 1 0 4 2 2 0 0 1 0-4z"/>';
$kolom = [
    ['nama', 'text', 'Masukkan nama lengkapmu', 'Nama lengkap', $orang, 'name'],
    ['email', 'email', 'Pakai emailmu yang aktif, ya', 'Email', '<path d="M2 5h20v2l-10 6L2 7zm0 4.5 10 6 10-6V20H2z"/>', 'email'],
    ['no_telpon', 'tel', 'Nomor WhatsApp yang bisa dihubungi', '08xxxxxxxxxx', '<path d="M6 2l4 1 1 5-3 2c1 3 3 5 6 6l2-3 5 1 1 4c0 2-2 4-4 4C10 22 2 14 2 6c0-2 2-4 4-4z"/>', 'tel'],
    ['password', 'password', 'Jangan sampai orang lain tahu!', 'Kata sandi, minimal 8 karakter', $kunci, 'new-password'],
    ['password_confirmation', 'password', 'Ketik sekali lagi', 'Ulangi kata sandi', $kunci, 'new-password'],
];
@endphp
@section('isi')
<h2>Buat akunnya dulu</h2>
<p>{{ $role === 'mandala' ? 'Akun Mandala bisa dipakai setelah diverifikasi Mandala yang aktif.' : 'Daftar sebagai Volunteer' }}</p>
<form method="POST" action="{{ url('/register/'.$role) }}">@csrf
    @foreach ($kolom as [$nama, $tipe, $label, $contoh, $ikon, $isiOtomatis])
    <div class="isian"><label for="{{ $nama }}">{{ $label }}</label><div><svg viewBox="0 0 24 24" fill="currentColor">{!! $ikon !!}</svg><input type="{{ $tipe }}" id="{{ $nama }}" name="{{ $nama }}" placeholder="{{ $contoh }}" autocomplete="{{ $isiOtomatis }}" @if ($tipe !== 'password') value="{{ old($nama) }}" @endif required></div>@error($nama)<small>{{ $message }}</small>@enderror</div>
    @endforeach
    <label class="centang"><input type="checkbox" name="setuju" value="1" id="setuju" @checked(old('setuju')) required> Ya, aku setuju! Yuk, mulai serunya jadi {{ $role === 'mandala' ? 'Mandala' : 'volunteer' }}!</label>
    @error('setuju')<div class="pesan">{{ $message }}</div>@enderror
    <button class="tombol" type="submit">Daftar</button>
</form>
<div class="pindah"><span>Sudah punya akun?</span><a class="tombol" href="{{ url('/login/'.$role) }}">Masuk</a></div>
@endsection
