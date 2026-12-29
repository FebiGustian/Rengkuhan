@extends('volunteer.partials.layout')
@section('judul', 'Dashboard')
@section('menu', 'dashboard')
@section('gaya')
body { background:#d3e6fc url('{{ asset('images/masuk/latar-langit.jpg') }}') center/cover fixed !important; }
.topbar { background:#78b4fbcc !important; border-bottom:1px solid #ffffff80; }
.content { max-width:none; padding:12px 16px 24px !important; }
.dash { display:grid; gap:14px; }
.sapaan { min-height:190px; padding:28px 32px; border-radius:12px; background:#a9d2fb url('{{ asset('images/masuk/banner-kegiatan.webp') }}') right center/cover; } .sapaan h1 { margin:0 0 6px; color:#5c4b99; font-size:36px; font-weight:700; } .sapaan p { max-width:440px; margin:0; color:#3f3570; font-size:15px; font-weight:700; line-height:1.45; }
.ringkas { display:grid; grid-template-columns:1fr 1.12fr 1.25fr; gap:12px; }
.ringkas a { display:flex; align-items:center; gap:16px; min-height:128px; padding:14px 16px; border-radius:12px; background:#e8dff5; color:#4b3d83; text-decoration:none; box-shadow:0 3px 5px #3b2f6626; } .ringkas a:nth-child(2) { background:#dbecfd; } .ringkas a:nth-child(3) { background:#fff1d3; } .ringkas a:hover { filter:brightness(.98); }
.bulat { display:grid; flex:0 0 60px; width:60px; height:60px; place-items:center; border-radius:50%; background:#c6bbea; color:#3c2f78; } .ringkas a:nth-child(2) .bulat { background:#a7d0f5; } .ringkas a:nth-child(3) .bulat { background:#ffd98a; } .bulat svg { width:32px; height:32px; }
.ringkas .teks { flex:1; min-width:0; font-size:13px; } .ringkas b { display:block; font:500 14px Poppins, sans-serif; } .ringkas strong { display:flex; align-items:center; gap:10px; margin:2px 0 4px; font:600 28px/1.2 Poppins, sans-serif; } .ringkas a:nth-child(3) strong { font-size:23px; }
.ok { flex:none; width:26px; height:26px; } .panah { flex:none; width:20px; color:#7a6fa6; }
.dua { display:grid; grid-template-columns:minmax(0, 1fr) minmax(280px, 34%); gap:12px; } .kiri { display:grid; grid-template-rows:auto 1fr; gap:14px; min-width:0; }
.kotak { min-width:0; padding:14px 16px 16px; border-radius:12px; background:#f3effcf2; box-shadow:0 3px 5px #3b2f6626; } .kepala { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:10px; } .kepala h2 { display:flex; align-items:center; gap:10px; margin:0; color:#5c4b99; font-size:18px; font-weight:600; } .kepala a { color:#5c4b99; font:500 13px Poppins, sans-serif; text-decoration:none; white-space:nowrap; } .kepala a:hover { text-decoration:underline; }
.saya { display:flex; align-items:center; gap:12px; margin-top:8px; padding:8px 14px 8px 8px; border:1px solid #aaa2c4; border-radius:10px; color:#5c4b99; font-size:12.5px; } .saya > div { flex:1; min-width:0; } .saya h3 { margin:0 0 3px; font-size:14px; font-weight:600; }
.mini { display:grid; flex:0 0 78px; width:78px; height:58px; place-items:center; border-radius:8px; object-fit:cover; background:linear-gradient(135deg, #d8eafa, #ddd2f5); color:#8a7dbb; } .mini svg { width:24px; }
.meta { display:flex; flex-wrap:wrap; gap:2px 12px; } .meta span, .tersedia .meta span { display:inline-flex; align-items:center; gap:5px; } .meta svg { width:14px; height:14px; flex:none; }
.tanda { display:inline-block; margin:5px 4px 0 0; padding:3px 11px; border-radius:20px; background:#d3cbf0; color:#43357c; font:500 11px Poppins, sans-serif; } .tanda.hijau { background:#bff0b4; color:#1f5a27; } .tanda.kuning { background:#fdeab8; color:#745000; } .tanda.merah { background:#f7bcc0; color:#7c1c25; }
.tautan { color:#4b3d83; font:500 12.5px Poppins, sans-serif; white-space:nowrap; }
.geser { position:relative; } .tersedia { display:grid; grid-auto-flow:column; grid-auto-columns:calc(50% - 6px); gap:12px; overflow-x:auto; scroll-snap-type:x mandatory; scrollbar-width:none; } .tersedia::-webkit-scrollbar { display:none; }
.tersedia article { display:flex; gap:12px; min-width:0; padding:12px; border:1px solid #aaa2c4; border-radius:10px; scroll-snap-align:start; color:#5c4b99; font-size:12.5px; } .tersedia .mini { flex:0 0 46%; width:46%; height:150px; } .tersedia article > div:last-child { display:flex; flex:1; min-width:0; flex-direction:column; align-items:flex-start; gap:7px; } .tersedia h3 { display:-webkit-box; margin:0; overflow:hidden; font-size:14.5px; font-weight:600; -webkit-box-orient:vertical; -webkit-line-clamp:3; } .tersedia .tanda { margin:auto 0 0; padding:5px 13px; }
.maju { position:absolute; z-index:2; top:50%; right:-10px; display:grid; width:34px; height:34px; place-items:center; padding:0; border:2.5px solid #5c4b99; border-radius:50%; background:#f3effc; color:#5c4b99; transform:translateY(-50%); cursor:pointer; } .maju svg { width:18px; } .maju[hidden] { display:none; }
.umum { position:relative; min-height:190px; padding:18px 18px 34px; border-radius:10px; background:#fff; box-shadow:0 3px 5px #3b2f6633; color:#5c4b99; font-size:14px; line-height:1.5; } .umum h3 { margin:0 0 8px; font-size:20px; font-weight:600; } .umum p { margin:0; } .umum .tautan { display:inline-block; margin-top:8px; } .umum article[hidden] { display:none; }
.titik { position:absolute; bottom:6px; left:0; display:flex; width:100%; justify-content:center; } .titik button { display:grid; width:24px; height:24px; place-items:center; padding:0; border:0; background:none; cursor:pointer; } .titik i { width:9px; height:9px; border-radius:50%; background:#d5d0e2; } .titik [aria-current=true] i { background:#5c4b99; }
.kutipan { display:block; width:100%; margin-top:12px; border-radius:8px; } .hampa { padding:22px 12px; color:#706987; font-size:13px; text-align:center; }
@media (max-width:1150px) { .ringkas { grid-template-columns:repeat(3, 1fr); } .ringkas a { gap:10px; } .bulat { flex-basis:46px; width:46px; height:46px; } .bulat svg { width:24px; } .panah { display:none; } }
@media (max-width:980px) { .dua { grid-template-columns:1fr; } }
@media (max-width:680px) { .ringkas { grid-template-columns:1fr; } .ringkas a { min-height:88px; } .panah { display:block; } .sapaan { min-height:170px; padding:20px; background-position:80% center; } .sapaan h1 { font-size:27px; } .sapaan p { max-width:58%; font-size:13px; } .tersedia { grid-auto-columns:88%; } .saya { flex-wrap:wrap; } }
@endsection
@section('isi')
@php
$svg = fn (string $isi) => new \Illuminate\Support\HtmlString('<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$isi.'</svg>');
$kalender = $svg('<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01"/>');
$lokasi = $svg('<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.800 7 11 7 11z"/><circle cx="12" cy="10" r="2.500"/>');
$panah = new \Illuminate\Support\HtmlString('<svg class="panah" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 12h18M15 6l6 6-6 6"/></svg>');
$centang = new \Illuminate\Support\HtmlString('<svg class="ok" viewBox="0 0 26 26" aria-hidden="true"><circle cx="13" cy="13" r="13" fill="#4caf50"/><path d="M7.500 13.500l4 4 7-8" fill="none" stroke="#fff" stroke-width="2.500"/></svg>');
$belumLunas = $totalTagihan - $totalLunas;
@endphp
<div class="dash">
<section class="sapaan"><h1>Halo, {{ $volunteer->Nama_Panggilan ?: $volunteer->Nama }}!</h1><p>Senang sekali kamu sudah bergabung sebagai volunteer Ranah Rengkuh. Yuk, lanjutkan kontribusimu dan sebarkan kebaikan!</p></section>
<section class="ringkas" aria-label="Ringkasan">
    <a href="{{ route('volunteer.riwayat.pendaftaran') }}"><span class="bulat">{{ $kalender }}</span><span class="teks"><b>Kegiatan Diikuti</b><strong>{{ $totalDiikuti }}</strong>Kegiatan terdaftar</span>{{ $panah }}</a>
    <a href="{{ route('volunteer.pembayaran') }}"><span class="bulat">{{ $svg('<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 9h20M15 13h3v3h-3z"/>') }}</span><span class="teks"><b>Status Pembayaran</b><strong>{{ $totalLunas }} / {{ $totalTagihan }} @if ($totalTagihan && ! $belumLunas){{ $centang }}@endif</strong>{{ $totalTagihan ? $totalLunas.' lunas · '.$belumLunas.' belum bayar' : 'Belum ada tagihan' }}</span>{{ $panah }}</a>
    <a href="{{ route('volunteer.riwayat.pendaftaran') }}"><span class="bulat"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="7" r="5"/><path d="M2 22c0-6 4-9 10-9s10 3 10 9z"/></svg></span><span class="teks"><b>Status Pendaftaran</b><strong>{{ $totalDiikuti ? 'Terdaftar' : 'Belum daftar' }} @if ($totalDiikuti){{ $centang }}@endif</strong>{{ $totalDiikuti ? $totalDiikuti.' kegiatan sudah didaftarkan' : 'Pilih kegiatan pertamamu' }}</span>{{ $panah }}</a>
</section>
<div class="dua"><div class="kiri">
    <section class="kotak"><div class="kepala"><h2>Kegiatan Saya</h2><a href="{{ route('volunteer.riwayat.pendaftaran') }}">Lihat Semua →</a></div>
    @forelse ($kegiatanSaya as $p)
        @php $k = $p->kegiatan; $bayar = $p->pembayaranTerakhir(); $foto = $k->fotoUrl(); @endphp
        <div class="saya">@if ($foto)<img class="mini" src="{{ $foto }}" alt="">@else<span class="mini">{{ $kalender }}</span>@endif
        <div><h3>{{ $k->Nama_Kegiatan }}</h3><div class="meta"><span>{{ $kalender }}{{ $k->Tanggal_Kegiatan->format('d/m/Y') }}</span><span>{{ $lokasi }}{{ $k->Lokasi ?: 'Menyusul' }}</span></div><span class="tanda {{ $k->sudahLewat() ? '' : 'hijau' }}">{{ $k->sudahLewat() ? 'Selesai' : 'Aktif' }}</span>@if ($bayar)@php $status = $p->statusVolunteer(); @endphp<span class="tanda {{ $bayar->perluDibayar() ? $status['warna'] : '' }}">{{ $bayar->perluDibayar() ? $status['teks'] : ((float) $bayar->Nominal > 0 ? 'Lunas' : 'Gratis') }}</span>@endif</div>
        <a class="tautan" href="{{ route('volunteer.kegiatan.detail', $k->ID_Kegiatan) }}">Lihat Detail</a></div>
    @empty<div class="hampa">Kamu belum mendaftar kegiatan. Pilih salah satu di bawah, ya!</div>@endforelse
    </section>
    <section class="kotak"><div class="kepala"><h2>Kegiatan Tersedia</h2><a href="{{ route('volunteer.kegiatan') }}">Lihat Semua →</a></div>
    @if ($kegiatanTersedia->isEmpty())<div class="hampa">Belum ada kegiatan baru saat ini.</div>@else
    <div class="geser"><div class="tersedia" id="tersedia" tabindex="0" aria-label="Kegiatan tersedia">
    @foreach ($kegiatanTersedia as $k)
        @php $sisa = max(0, $k->Kuota - $k->pendaftaran_count); $foto = $k->fotoUrl(); @endphp
        <article>@if ($foto)<img class="mini" src="{{ $foto }}" alt="" loading="lazy">@else<span class="mini">{{ $kalender }}</span>@endif<div><h3>{{ $k->Nama_Kegiatan }}</h3><div class="meta"><span>{{ $kalender }}{{ $k->Tanggal_Kegiatan->format('d/m/Y') }}</span><span>{{ $lokasi }}{{ $k->Lokasi ?: 'Menyusul' }}</span></div><a class="tautan" href="{{ route('volunteer.kegiatan.detail', $k->ID_Kegiatan) }}">Lihat Detail</a><span class="tanda {{ $sisa ? 'hijau' : 'merah' }}">{{ $sisa ? 'Sisa kuota '.$sisa : 'Kuota Penuh' }}</span></div></article>
    @endforeach
    </div><button class="maju" id="maju" type="button" aria-label="Kegiatan berikutnya" hidden>{{ $svg('<path d="M9 5l7 7-7 7"/>') }}</button></div>@endif
    </section>
</div>
<section class="kotak"><div class="kepala"><h2><svg width="24" height="24" viewBox="0 0 24 24" fill="#2f2468" aria-hidden="true"><path d="M20 3v16l-9-4H9v5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-5a3 3 0 0 1-3-3v-2a3 3 0 0 1 3-3h6z"/></svg>Pengumuman</h2></div>
    <div class="umum" id="pengumuman">@forelse ($pengumuman as $u)<article @if (! $loop->first) hidden @endif><h3>{{ $u['judul'] }}</h3>@foreach ($u['isi'] as $baris)<p>{{ $baris }}</p>@endforeach<a class="tautan" href="{{ $u['url'] }}">{{ $u['tombol'] }}</a></article>@empty<article><h3>Belum ada pengumuman</h3><p>Pengingat kegiatan dan pembayaranmu akan muncul di sini.</p></article>@endforelse
    @if ($pengumuman->count() > 1)<div class="titik">@foreach ($pengumuman as $u)<button type="button" aria-label="Pengumuman {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"><i></i></button>@endforeach</div>@endif</div>
    <img class="kutipan" src="{{ asset('images/masuk/kutipan.webp') }}" alt="Langkah kecil kamu, berarti besar untuk mereka">
</section></div></div>
<script>
(() => {
    const kotak = document.getElementById('pengumuman'), isi = [...kotak.querySelectorAll('article')], titik = [...kotak.querySelectorAll('.titik button')];
    let aktif = 0, putar;
    const tampil = (n) => { aktif = n % isi.length; isi.forEach((el, i) => { el.hidden = i !== aktif; }); titik.forEach((el, i) => el.setAttribute('aria-current', i === aktif)); };
    const mulai = () => { clearInterval(putar); if (isi.length > 1 && !matchMedia('(prefers-reduced-motion: reduce)').matches) putar = setInterval(() => tampil(aktif + 1), 6000); };
    titik.forEach((el, i) => { el.onclick = () => { tampil(i); mulai(); }; });
    ['mouseenter', 'focusin'].forEach((e) => kotak.addEventListener(e, () => clearInterval(putar)));
    ['mouseleave', 'focusout'].forEach((e) => kotak.addEventListener(e, mulai));
    mulai();
    const rel = document.getElementById('tersedia'), maju = document.getElementById('maju');
    if (rel) {
        const cek = () => { maju.hidden = rel.scrollWidth <= rel.clientWidth + 4; };
        maju.onclick = () => { const habis = rel.scrollLeft + rel.clientWidth >= rel.scrollWidth - 8; rel.scrollTo({ left: habis ? 0 : rel.scrollLeft + rel.firstElementChild.offsetWidth + 12, behavior: 'smooth' }); };
        cek(); addEventListener('resize', cek);
    }
})();
</script>
@endsection
