<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('judul') | Ranah Rengkuh</title>
<style>
* { box-sizing:border-box; }
body { margin:0; font-family:'Segoe UI', Arial, sans-serif; background:#eaf4ff; color:#43396d; }
.main { min-height:100vh; margin-left:256px; }
.topbar { min-height:58px; display:flex; align-items:center; justify-content:space-between; gap:12px; padding:10px 28px; background:#7bbcf5; color:#3b2c68; font-size:13px; font-weight:600; }
.content { max-width:1240px; padding:24px 26px 48px; }
.page-title { margin:0 0 6px; color:#3b2c68; font-size:26px; font-weight:800; }
.page-subtitle { margin:0 0 20px; color:#71668f; font-size:13px; }
.pesan { margin-bottom:16px; padding:12px 15px; border-radius:9px; font-size:13px; background:#e4f6eb; color:#17643a; }
.pesan.galat { background:#fff0ef; color:#a12b2b; } .pesan.info { background:#e8e2f6; color:#4a3975; }
.judul-bagian { display:flex; align-items:center; justify-content:space-between; gap:10px; margin:28px 0 12px; color:#493a80; font-size:18px; }
.judul-bagian a, .judul-bagian span { font-size:12px; font-weight:700; color:#5d4692; }
.kisi-kegiatan { display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:14px; }
.kartu { display:flex; flex-direction:column; overflow:hidden; border:1px solid #ddd7e9; border-radius:14px; background:#fff; }
.kartu-foto { position:relative; display:grid; height:150px; place-items:center; background:linear-gradient(135deg,#d8eafa,#e8def7); color:#867ab9; font-size:14px; font-weight:700; }
.kartu-foto img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; }
.program { position:absolute; top:10px; left:10px; padding:5px 12px; border-radius:99px; background:#ded7f4; color:#55447a; font-size:11px; font-weight:800; }
.kartu-isi { display:flex; flex:1; flex-direction:column; gap:6px; padding:14px; font-size:13px; color:#63578b; }
.kartu-isi h3 { margin:0; color:#493a80; font-size:16px; }
.kartu-isi .btn { margin-top:auto; }
.baris-kegiatan { display:flex; align-items:center; gap:14px; margin-bottom:10px; padding:14px; border-radius:12px; background:#fff; border:1px solid #e6e0f2; }
.baris-kegiatan > div { flex:1; min-width:0; } .baris-kegiatan strong { display:block; margin-bottom:4px; color:#493a80; font-size:15px; } .baris-kegiatan small { color:#746a92; font-size:12px; }
.label { display:inline-block; padding:5px 11px; border-radius:99px; background:#d6f2d2; color:#276437; font-size:11px; font-weight:700; white-space:nowrap; } .label.kuning { background:#fff3d9; color:#875504; } .baris-kegiatan .catatan-lewat { display:block; margin-top:4px; color:#a32020; } .btn:disabled { background:#d5d0e2 !important; color:#6f6886 !important; cursor:not-allowed; } .label.merah { background:#fde8e8; color:#a32020; } .label.abu { background:#ece8f4; color:#6b5f86; }
.btn { display:inline-flex; min-height:42px; align-items:center; justify-content:center; padding:0 16px; border:1px solid transparent; border-radius:9px; background:#5d4692; color:#fff; font:inherit; font-size:13px; font-weight:700; text-decoration:none; cursor:pointer; }
.btn.kedua { background:#fff; border-color:#d5cde8; color:#5d4692; }
.kosong { padding:30px 18px; border:1px dashed #cfc6e3; border-radius:14px; background:#fff; color:#7d719d; text-align:center; font-size:13px; }
@media (max-width:860px) { .content { padding:18px 16px 36px; } .topbar { padding:10px 16px; } .baris-kegiatan { flex-wrap:wrap; } .baris-kegiatan > div { flex-basis:100%; } }
@yield('gaya')
</style>
@include('volunteer.partials.sidebar-styles')
</head>
<body>
@include('volunteer.partials.sidebar', ['activeMenu' => $__env->yieldContent('menu')])
<main class="main"><header class="topbar"><span>@yield('judul')</span>@include('partials.account-header-actions', ['role' => 'volunteer'])</header>
<div class="content">
@if (session('success'))<div class="pesan" role="status">{{ session('success') }}</div>@endif
@if (session('info'))<div class="pesan info" role="status">{{ session('info') }}</div>@endif
@if (session('error'))<div class="pesan galat" role="alert">{{ session('error') }}</div>@endif
@yield('isi')
</div></main>
</body></html>
