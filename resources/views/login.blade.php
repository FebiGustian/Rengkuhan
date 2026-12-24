@extends('partials.masuk-layout')
@php $gagal = $errors->has('login'); @endphp
@section('judul', 'Masuk sebagai '.$roleLabel)
@section('sambutan')Selamat datang<br>di AKSIARA @endsection
@section('slogan')meRengkuh di Ranah,<br> tak berjauh @endsection
@section('kelas-kotak', 'ada-tokoh')
@section('isi')
<h2>Masuk</h2>
<p>@if ($gagal)Ulangi lagi email dan<br>kata sandinya, ya @else Hore! Kamu masuk<br>sebagai {{ $roleLabel }} @endif</p>
@if ($errors->any())<div class="pesan" role="alert">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ url('/login/'.$role) }}">@csrf
    <div class="isian"><label for="email">Masukkan email akunmu</label><div><svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="7" r="5"/><path d="M2 22c0-6 4-9 10-9s10 3 10 9z"/></svg><input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email" autocomplete="username" required></div></div>
    <div class="isian"><label for="password">Jangan sampai orang lain tahu!</label><div><svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 6a6 6 0 1 0 5.7 8H15v3h3v-3h4v-4h-9.3A6 6 0 0 0 7 6zm0 4a2 2 0 1 1 0 4 2 2 0 0 1 0-4z"/></svg><input type="password" id="password" name="password" placeholder="Kata sandi" autocomplete="current-password" required></div></div>
    <label class="centang"><input type="checkbox" name="ingat" value="1" id="ingat" @checked(old('ingat'))> Ingat aku selama 14 hari</label>
    <button class="tombol" type="submit">Masuk</button>
</form>
@unless ($gagal)<div class="pindah"><span>Kamu belum punya akun?</span><a class="tombol" href="{{ url('/register/'.$role) }}">Daftar</a></div>@endunless
<a class="kembali" href="{{ route('home') }}">← Ganti posisi</a>
@endsection
