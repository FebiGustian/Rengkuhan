@extends('partials.masuk-layout')
@section('judul', 'Selamat datang')
@section('sambutan')Selamat datang<br>di AKSIARA @endsection
@section('slogan')meRengkuh di Ranah,<br> tak berjauh @endsection
@section('kelas-kotak', 'ada-tokoh')
@section('gaya')
.kotak.ada-tokoh { padding-bottom:170px; }
.memuat { position:fixed; z-index:50; inset:0; display:grid; align-content:center; justify-items:center; gap:46px; padding:24px; background:#7d86a0e0; text-align:center; }
.memuat[hidden] { display:none; }
.jalur { position:relative; width:min(640px, 80vw); height:22px; border:2px solid #2a2347; border-radius:14px; background:#fff; }
.jalur i { display:block; width:100%; height:100%; border-radius:12px; background:#a99bd8; transform-origin:left; animation:isi 1.5s ease-in-out both; }
.jalur svg { position:absolute; top:50%; left:0; width:74px; margin:-27px 0 0 -37px; animation:terbang 1.5s ease-in-out both; }
.memuat p { margin-top:-24px; color:#fff; font:400 24px 'Lilita One', sans-serif; }
@keyframes isi { from { transform:scaleX(0); } } @keyframes terbang { to { left:100%; } }
@endsection
@section('isi')
<h2>Masuk sebagai:</h2><p>Posisi kamu jadi apa?<br>prok prok prok</p>
<form id="pilih-peran" action="{{ route('pilih-role') }}" method="POST">@csrf
    <div class="isian" style="margin-bottom:34px"><label for="role">Posisi</label><select name="role" id="role" required><option value="">Pilih di sini</option><option value="mandala">Mandala (Pengurus)</option><option value="volunteer">Volunteer</option></select></div>
    <button class="tombol" type="submit">Ayok!</button>
</form>
@endsection
@section('skrip')
<div class="memuat" id="memuat" role="status" hidden><div class="judul-besar">Selamat datang<br>di Rengkuhan</div><div class="jalur"><i></i><svg viewBox="0 0 74 54" aria-hidden="true"><path d="M2 3L72 28L26 33Z" fill="#fbd9b8"/><path d="M2 3L26 33L12 50Z" fill="#e8b48d"/><path d="M12 50L26 33L72 28Z" fill="#f4c6a0"/></svg></div><p>Memuat...</p></div>
<script>
const memuat = document.getElementById('memuat'), formPeran = document.getElementById('pilih-peran');
formPeran.addEventListener('submit', (e) => {
    e.preventDefault();
    memuat.hidden = false;
    setTimeout(() => formPeran.submit(), matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 1500);
});
window.addEventListener('pageshow', () => { memuat.hidden = true; });
</script>
@endsection
