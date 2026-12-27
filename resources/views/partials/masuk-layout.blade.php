<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('judul') | Aksiara</title>
<style>
@font-face { font-family:'Lilita One'; src:url('{{ asset('fonts/lilita-one.woff2') }}') format('woff2'); font-display:swap; }
@font-face { font-family:Fredoka; font-weight:400; src:url('{{ asset('fonts/fredoka-400.woff2') }}') format('woff2'); font-display:swap; }
@font-face { font-family:Fredoka; font-weight:600; src:url('{{ asset('fonts/fredoka-600.woff2') }}') format('woff2'); font-display:swap; }
* { box-sizing:border-box; margin:0; }
body { position:relative; min-height:100vh; overflow-x:hidden; background:#c5e0fd; color:#40549d; font-family:Fredoka, 'Segoe UI', sans-serif; }
.langit { position:fixed; inset:0; background:url('{{ asset('images/masuk/latar-langit.jpg') }}') center/cover; }
.angkasa { position:fixed; inset:0; overflow:hidden; pointer-events:none; }
.awan-besar { position:absolute; top:calc(36vh + min(3.2vw, 27px)); left:calc(27vw + min(8.2vw, 124px)); width:min(40.4vw, 614px); opacity:.95; animation:awan-berayun 18s ease-in-out infinite alternate; }
/* Menyeberang dari kiri ke kanan. --x adalah posisi diam saat animasi dimatikan. */
.lintas { position:absolute; top:var(--y); left:var(--x); width:var(--w); animation:menyeberang var(--lama) linear var(--mulai) infinite; }
.lintas.awan { opacity:.95; }
.burung { display:block; width:100%; overflow:visible; fill:#cc7650; stroke:#cc7650; stroke-width:.6; animation:naik-turun 4.5s ease-in-out var(--jeda) infinite alternate; }
.burung path { transform-origin:38px 31px; animation:sayap-kiri 2.6s ease-in-out var(--jeda) infinite; }
.burung path + path { animation-name:sayap-kanan; }
.angin { position:absolute; inset:0; width:100%; height:100%; fill:none; stroke:#fff; stroke-width:3; stroke-linecap:round; }
.angin path { stroke-dasharray:.28 2; stroke-dashoffset:.3; opacity:0; animation:hembusan 7s ease-in-out infinite; }
.tirai { position:fixed; top:0; left:0; width:min(17vw, 260px); height:62vh; pointer-events:none; }
.tirai { overflow:visible; }
.tirai path { transform-origin:0 0; animation:tirai-tertiup 5.5s ease-in-out infinite alternate; }
.tirai path:nth-child(2) { animation-duration:4.6s; animation-delay:-2s; } .tirai path:nth-child(3) { animation-duration:6.4s; animation-delay:-3.5s; }
.tirai.kanan { left:auto; right:0; transform:scaleX(-1); }
.halaman { position:relative; display:grid; grid-template-columns:minmax(0, 1fr) minmax(340px, 440px); gap:5vw; align-items:center; max-width:1240px; min-height:100vh; margin:auto; padding:32px 7vw; }
.sambutan { align-self:start; padding-top:12vh; }
.judul-besar { color:#5b4796; font:400 clamp(42px, 5.6vw, 78px)/1.12 'Lilita One', Fredoka, sans-serif; paint-order:stroke fill; -webkit-text-stroke:8px #fff; filter:drop-shadow(0 3px 2px #5b479630); }
.slogan { margin:16px 0 0 7%; font-size:clamp(17px, 1.6vw, 22px); font-weight:600; line-height:1.4; }
.tokoh-pesawat { position:fixed; bottom:9vh; left:4vw; width:clamp(210px, 25vw, 360px); max-height:44vh; object-fit:contain; pointer-events:none; animation:melayang 5s ease-in-out infinite; }
.kotak { position:relative; padding:34px 32px 38px; border:5px solid #ffffffb8; border-radius:42px; background:#ffffff2e; box-shadow:0 8px 30px #5b479618; }
.kotak.ada-tokoh { padding-bottom:118px; }
.tokoh-buku { position:absolute; right:-58px; bottom:-42px; width:215px; pointer-events:none; }
.kotak h2 { color:#3f56a6; font:400 34px/1.2 'Lilita One', Fredoka, sans-serif; text-align:center; }
.kotak > p { margin:8px 0 18px; color:#37498c; font-size:17px; font-weight:600; line-height:1.35; text-align:center; }
.isian { margin-bottom:12px; }
.isian label { display:block; margin:0 0 5px 16px; color:#34468a; font-size:13px; font-weight:600; }
.isian > div { position:relative; }
.isian svg { position:absolute; top:50%; left:18px; width:21px; height:21px; transform:translateY(-50%); color:#5b4796; pointer-events:none; }
.isian input, .isian select { width:100%; min-height:48px; padding:10px 18px 10px 52px; border:2px solid #fff; border-radius:26px; background:#fff; color:#3b2f66; font:400 16px Fredoka, sans-serif; }
.isian select { padding-left:18px; border-radius:12px; border-color:#8579b8; font-size:18px; }
.isian input::placeholder { color:#a29db6; }
.isian input:focus, .isian select:focus { outline:3px solid #8579b8; outline-offset:1px; }
.isian small { display:block; margin:4px 16px 0; padding:3px 9px; border-radius:8px; background:#fff0f0; color:#a51d1d; font-size:13px; }
.centang { display:flex; align-items:center; gap:12px; margin:14px 6px; color:#34468a; font-size:15px; font-weight:600; line-height:1.3; cursor:pointer; }
.centang input { flex:0 0 24px; width:24px; height:24px; accent-color:#5b4796; }
.tombol { display:flex; width:100%; min-height:54px; align-items:center; justify-content:center; padding:0 26px; border:3px solid #fff; border-radius:30px; background:#7867ad; color:#fff; font:400 19px 'Lilita One', Fredoka, sans-serif; letter-spacing:.3px; text-decoration:none; cursor:pointer; transition:background .15s, transform .15s; }
.tombol:hover { background:#65549b; transform:translateY(-1px); }
.tombol:focus-visible, a:focus-visible { outline:3px solid #34468a; outline-offset:2px; }
.pindah { margin-top:18px; } .pindah span { display:block; margin:0 0 6px 8px; font-size:16px; color:#34468a; } .pindah .tombol { width:auto; max-width:180px; }
.kembali { display:inline-block; margin-top:16px; color:#34468a; font-size:14px; font-weight:600; }
.pesan { margin-bottom:14px; padding:11px 15px; border-radius:14px; background:#fff; color:#a51d1d; font-size:14px; } .pesan.sukses { color:#17643a; }
@keyframes melayang { 50% { transform:translateY(-12px) rotate(1deg); } }
@keyframes awan-berayun { from { transform:translateX(-5vw); } to { transform:translate(6vw, -8px); } }
@keyframes menyeberang { from { transform:translate(calc(-110% - var(--x)), var(--dari, 0vh)); } to { transform:translate(calc(105vw - var(--x)), var(--ke, 0vh)); } }
@keyframes naik-turun { from { transform:translateY(-9px) rotate(-3deg); } to { transform:translateY(11px) rotate(4deg); } }
@keyframes sayap-kiri { 0%, 30%, 60%, 100% { transform:rotate(0); } 15%, 45% { transform:rotate(-34deg); } 8%, 38% { transform:rotate(12deg); } }
@keyframes sayap-kanan { 0%, 30%, 60%, 100% { transform:rotate(0); } 15%, 45% { transform:rotate(38deg); } 8%, 38% { transform:rotate(-12deg); } }
@keyframes hembusan { 0% { stroke-dashoffset:.3; opacity:0; } 12% { opacity:.75; } 48% { opacity:.75; } 62%, 100% { stroke-dashoffset:-1.02; opacity:0; } }
@keyframes tirai-tertiup { from { transform:scaleX(.95) skewY(-1deg); } to { transform:scaleX(1.13) skewY(2.5deg); } }
@media (max-width:860px) {
    .halaman { grid-template-columns:minmax(0, 460px); justify-content:center; align-content:start; gap:22px; padding:28px 20px 60px; }
    .sambutan { padding:6px 0 0; text-align:center; } .slogan { margin:8px 0 0; } .slogan br { display:none; } .judul-besar { font-size:42px; -webkit-text-stroke-width:6px; }
    .tokoh-pesawat { display:none; } .kotak { padding:26px 20px 30px; border-radius:32px; } .tokoh-buku { right:-10px; width:170px; bottom:-34px; }
    .lintas.unggas, .angin { display:none; } .awan-besar { left:19vw; width:73vw; }
    .tirai { width:80px; height:40vh; opacity:.7; }
}
@media (prefers-reduced-motion:reduce) { * { animation:none !important; transition:none !important; } }
@yield('gaya')
</style>
</head>
<body>
<div class="langit" aria-hidden="true"></div>
<div class="angkasa" aria-hidden="true">
    <img class="awan-besar" src="{{ asset('images/masuk/awan-besar.webp') }}" alt="">
    @foreach ([['awan-kecil', '27vw', '74vh', 'min(19vw, 290px)', '75s', '-28s'], ['awan-tipis', '58vw', '51vh', 'min(8.5vw, 125px)', '95s', '-58s'], ['awan-tipis', '32vw', '58vh', 'min(5vw, 70px)', '120s', '-44s'], ['awan-kecil', '70vw', '13vh', 'min(11vw, 160px)', '105s', '-76s']] as [$gambar, $x, $y, $w, $lama, $mulai])
        <img class="lintas awan" style="--x:{{ $x }}; --y:{{ $y }}; --w:{{ $w }}; --lama:{{ $lama }}; --mulai:{{ $mulai }}" src="{{ asset("images/masuk/$gambar.webp") }}" alt="">
    @endforeach
    <svg class="angin" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice">
        @foreach ([['M-40 250C220 190 400 300 640 240S1010 170 1110 235C1160 275 1105 325 1070 290C1045 262 1090 235 1130 250', 0], ['M120 560C380 500 600 610 860 545S1240 500 1480 560', -2.4], ['M-40 760C240 700 470 800 720 740C830 712 850 790 800 795C760 795 765 750 810 752', -4.6], ['M420 110C680 60 860 160 1120 100S1380 80 1500 110', -5.8]] as [$garis, $jeda])
            <path pathLength="1" d="{{ $garis }}" style="animation-delay:{{ $jeda }}s"/>
        @endforeach
    </svg>
    @foreach ([['29vw', '6vh', '8.4vw', '34s', '-14s', '-1s', '6vh', '-6vh'], ['55vw', '2vh', '5.6vw', '42s', '-24s', '-2.2s', '0vh', '0vh'], ['54vw', '8vh', '5.8vw', '30s', '-19s', '-.4s', '12vh', '-6vh'], ['41vw', '26vh', '5.8vw', '38s', '-14s', '-3.1s', '42vh', '-58vh'], ['86vw', '15vh', '4.8vw', '46s', '-39s', '-1.7s', '-33vh', '7vh']] as [$x, $y, $w, $lama, $mulai, $jeda, $dari, $ke])
        <div class="lintas unggas" style="--x:{{ $x }}; --y:{{ $y }}; --w:{{ $w }}; --lama:{{ $lama }}; --mulai:{{ $mulai }}; --jeda:{{ $jeda }}; --dari:{{ $dari }}; --ke:{{ $ke }}"><svg class="burung" viewBox="0 0 80 34"><path d="M0 9Q22 8 37 27L39 34Q22 14 0 9Z"/><path d="M37 27Q50 6 80 0Q55 14 39 34Z"/></svg></div>
    @endforeach
</div>
@foreach (['', ' kanan'] as $sisi)<svg class="tirai{{ $sisi }}" viewBox="0 0 220 600" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0H20C70 70 95 150 72 235C98 330 92 400 220 560C130 560 40 500 0 430Z" fill="#9fd2f8"/><path d="M0 0H12C66 60 100 130 70 215C100 300 110 400 196 470C120 470 70 420 48 340C30 260 20 250 0 240Z" fill="#e9f7fd"/><path d="M0 330C30 440 90 520 205 552C120 566 40 520 0 460Z" fill="#dff2fd"/></svg>@endforeach
<main class="halaman">
    <section class="sambutan"><h1 class="judul-besar">@yield('sambutan')</h1>@hasSection('slogan')<p class="slogan">@yield('slogan')</p>@endif</section>
    <section class="kotak @yield('kelas-kotak')">
        @if (session('success'))<div class="pesan sukses" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="pesan" role="alert">{{ session('error') }}</div>@endif
        @yield('isi')
        @if (trim($__env->yieldContent('kelas-kotak')) === 'ada-tokoh')<img class="tokoh-buku" src="{{ asset('images/masuk/tokoh-buku.png') }}" alt="">@endif
    </section>
</main>
<img class="tokoh-pesawat" src="{{ asset('images/masuk/tokoh-pesawat.png') }}" alt="">
@yield('skrip')
@include('partials.custom-form-validation')
</body>
</html>
