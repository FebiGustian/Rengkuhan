<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('judul') | Ranah Rengkuh</title>
<style>
* { box-sizing:border-box; }
body { margin:0; font-family:'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; background:#eaf3ff; color:#3b2f66; }
.menu { display:flex; flex-direction:column; }
.main { min-height:100vh; }
.topbar { min-height:58px; background:#7bbcf5; display:flex; justify-content:space-between; align-items:center; gap:16px; padding:10px 32px; color:#2e2154; font-size:13px; font-weight:600; }
.content { padding:28px 32px 50px; }
.page-title { font-size:26px; font-weight:800; color:#3b2a68; margin:0 0 6px; }
.page-subtitle { font-size:13px; color:#6a5c8e; margin:0 0 22px; }
.title-row { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; }
.back-link { display:inline-block; margin-bottom:14px; color:#5d4692; font-size:13px; font-weight:700; text-decoration:none; }
.card { background:#fff; border:1px solid #ebe4f7; border-radius:16px; padding:22px; box-shadow:0 4px 18px rgba(60,45,110,.04); margin-bottom:18px; }
.card h2 { margin:0 0 14px; font-size:16px; color:#3b2a68; }
.pesan { border-radius:10px; padding:12px 16px; margin-bottom:18px; font-size:13px; }
.pesan-sukses { background:#e2f5e9; color:#17643a; }
.pesan-galat { background:#fdeaea; color:#a02525; }
.pesan-info { background:#fff6e0; color:#7a5208; }
.filter-form { display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end; }
.filter-form .field { flex:1 1 165px; }
.field { display:flex; flex-direction:column; gap:6px; min-width:0; }
.field label { font-size:12px; font-weight:700; color:#4b387e; }
.input { width:100%; min-height:42px; padding:10px 12px; border:1px solid #dcd3ee; border-radius:9px; background:#fff; color:#3b2a68; font:inherit; font-size:13px; }
.input:focus { outline:3px solid #e8e2f6; border-color:#867ab9; }
.field-error { color:#b42318; font-size:12px; }
.bantuan { color:#857b99; font-size:12px; line-height:1.5; }
.aksi-form { display:flex; gap:8px; }
.btn { display:inline-flex; align-items:center; justify-content:center; min-height:42px; padding:0 16px; border:1px solid transparent; border-radius:9px; background:#5d4692; color:#fff; font:inherit; font-size:13px; font-weight:700; text-decoration:none; white-space:nowrap; cursor:pointer; }
.btn:hover { background:#4a357b; }
.btn-kedua { background:#fff; border-color:#dcd3ee; color:#5d4692; }
.btn-kedua:hover { background:#f3effb; }
.btn-bahaya { background:#fff; border-color:#f3c5c5; color:#c02b2b; }
.btn-bahaya:hover { background:#fdf0f0; }
.btn-kecil { min-height:32px; padding:0 11px; font-size:12px; }
.table-wrap { overflow-x:auto; }
table.data { width:100%; border-collapse:collapse; font-size:13px; }
.data th { padding:12px 14px; text-align:left; white-space:nowrap; background:#e9e3f8; color:#43326f; border-bottom:2px solid #d9cff0; }
.data td { padding:13px 14px; border-bottom:1px solid #f0ecf7; color:#4b3d73; vertical-align:middle; }
.data tbody tr:hover td { background:#faf9fe; }
.data .kanan { text-align:right; font-variant-numeric:tabular-nums; white-space:nowrap; }
.data .aksi { display:flex; gap:6px; flex-wrap:nowrap; }
.data .aksi form { margin:0; }
.kosong { padding:34px 14px !important; text-align:center; color:#8376a3 !important; }
.label { display:inline-block; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:700; white-space:nowrap; }
.label-hijau { background:#e2f5e9; color:#1f6e41; }
.label-kuning { background:#fff3d9; color:#875504; }
.label-abu { background:#ece8f4; color:#6b5f86; }
.label-merah { background:#fdeaea; color:#a02525; }
.rincian { display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:18px; margin:0; }
.rincian dt { margin-bottom:4px; color:#857b9e; font-size:12px; }
.rincian dd { margin:0; color:#3b2a68; font-size:14px; font-weight:600; overflow-wrap:anywhere; white-space:pre-line; }
.rincian .lebar { grid-column:1 / -1; }
.rincian .lebar dd { font-weight:400; line-height:1.6; }
@media (max-width:760px) { .content { padding:20px 16px 36px; } .topbar { padding:10px 16px; } }
@yield('gaya')
</style>
@include('partials.mandala-sidebar-consistency')
</head>
<body>
@include('partials.mandala-sidebar')
<main class="main">
    <header class="topbar"><span>Manajemen / @yield('remah')</span>@include('partials.account-header-actions', ['role' => 'mandala'])</header>
    <section class="content">
        @if (session('success'))<div class="pesan pesan-sukses" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="pesan pesan-galat" role="alert">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="pesan pesan-galat" role="alert">{{ $errors->first() }}</div>@endif
        @yield('isi')
    </section>
</main>
@include('partials.tanggal-input')
@yield('skrip')
</body>
</html>
