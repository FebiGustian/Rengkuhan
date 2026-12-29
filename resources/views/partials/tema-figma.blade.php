{{-- Huruf, warna, dan sidebar sesuai desain Figma. Dimuat paling akhir agar menimpa gaya tiap halaman. --}}
<style>
@foreach ([500, 600, 700] as $tebal)@font-face { font-family:Poppins; font-weight:{{ $tebal }}; src:url('{{ asset("fonts/poppins-$tebal.woff2") }}') format('woff2'); font-display:swap; }
@endforeach
@foreach ([400, 700] as $tebal)@font-face { font-family:Nunito; font-weight:{{ $tebal }}; src:url('{{ asset("fonts/nunito-$tebal.woff2") }}') format('woff2'); font-display:swap; }
@endforeach
body { background:#f4f2fd; font-family:Nunito, 'Segoe UI', sans-serif; }
input, select, textarea { font-family:Nunito, 'Segoe UI', sans-serif !important; }
.page-title, h1, h2, h3, h4, th, label, .btn, .topbar, .judul-bagian { font-family:Poppins, 'Segoe UI', sans-serif !important; }
.page-title { color:#5c4b99 !important; font-size:25px !important; font-weight:700 !important; }
.page-subtitle, .subtitle { color:#706987 !important; font-size:14px !important; }
.topbar { min-height:58px; background:#78b4fb !important; color:#241c45 !important; font-weight:500 !important; }
.content { padding:28px 30px 48px; }
.sidebar { width:256px !important; padding:22px 0 0 !important; background:#ddd6f6 !important; box-shadow:none !important; }
.sidebar .brand { padding:0 24px 10px !important; border:0 !important; text-align:center; }
.sidebar .brand img { width:170px !important; margin:auto; }
.sidebar .brand-label { margin:8px 0 6px !important; font:500 10px Poppins, sans-serif !important; letter-spacing:.3px !important; }
.sidebar .menu { gap:0 !important; margin-top:6px !important; }
.sidebar .menu > a, .sidebar .menu .menu-keluar, .sidebar .volunteer-menu-button { min-height:46px !important; padding:11px 24px 11px 34px !important; border-radius:0 !important; color:#5c4b99 !important; font:500 14px Poppins, sans-serif !important; gap:14px !important; }
.sidebar .menu > a svg, .sidebar .menu .menu-keluar svg { width:20px !important; height:20px !important; flex:0 0 20px !important; fill:none !important; stroke:currentColor !important; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
.sidebar .menu > a:hover, .sidebar .menu .menu-keluar:hover, .sidebar .volunteer-menu-button:hover { background:#cfc6ef !important; color:#463681 !important; }
.sidebar .menu > a.active, .sidebar .volunteer-menu-button.active { background:#5c4b99 !important; color:#fff !important; }
.sidebar .volunteer-submenu { padding:4px 18px 4px 50px !important; } .sidebar .volunteer-submenu a { font-family:Poppins, sans-serif !important; font-weight:500 !important; }
.sidebar .menu-keluar::before { right:22px !important; left:22px !important; }
.sidebar .sidebar-awan { display:block; width:calc(100% - 20px); margin:auto 10px 0 0; padding-top:18px; pointer-events:none; }
.card, .table-card, .form-card, .filter-card { border:0 !important; border-radius:14px !important; box-shadow:none !important; }
.card h2, .card h3 { color:#241c45; font-weight:500 !important; }
.data th, table th { background:#f3f0fb !important; color:#5a5273 !important; border-bottom:0 !important; font-size:12.5px; font-weight:500 !important; }
.data td { color:#3c3558; border-bottom-color:#f4f1fb; } .data td strong { color:#4f3f8c; font-family:Poppins, sans-serif; font-weight:500; }
.filter-form .field { max-width:320px; }
.data td:first-child strong { white-space:normal; }
.input { background:#fcfbff; border-color:#ddd8ea; } .btn { border-radius:8px !important; font-weight:500 !important; background:#5c4b99; } .btn:hover { background:#493a80; }
select { -webkit-appearance:none !important; appearance:none !important; min-height:42px; padding-right:36px !important; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%235c4b99' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") !important; background-repeat:no-repeat !important; background-position:right 12px center !important; background-size:16px !important; }
.btn-kedua, .btn.kedua { background:#fff; border-color:#d9d3ea; color:#5c4b99; } .btn-kedua:hover, .btn.kedua:hover { background:#f4f2fd; } .btn-bahaya { background:#fff; } .btn-bahaya:hover { background:#fdf0f0; }
.dua-panel { display:grid; grid-template-columns:minmax(0, 1.9fr) minmax(260px, 1fr); gap:18px; align-items:start; }
.dua-panel .card { margin-bottom:0; }
.pasangan { margin:0; } .pasangan div { display:flex; justify-content:space-between; gap:20px; padding:8px 0; } .pasangan dt { flex:none; color:#706987; font-size:13px; } .pasangan dd { margin:0; color:#241c45; font:500 13px Poppins, sans-serif; text-align:right; overflow-wrap:anywhere; }
.uraian h3 { margin:14px 0 8px; font-size:14px; } .uraian p { margin:0; color:#5f5877; font-size:14px; line-height:1.6; white-space:pre-line; }
.foto-panel { display:block; width:100%; height:150px; margin-bottom:16px; border-radius:10px; object-fit:cover; background:#e9e4f8; }
.foto-kosong { display:grid; place-items:center; color:#7568a8; font:500 13px Poppins, sans-serif; }
.nama-panel { margin:0 0 12px; color:#5c4b99 !important; font-size:18px !important; font-weight:600 !important; }
.info-panel { margin:0 0 14px; color:#5f5877; font-size:13.5px; line-height:1.6; }
.kotak-ungu { margin-bottom:14px; padding:18px 20px; border-radius:12px; background:#f3f0fc; color:#5f5877; font-size:13px; } .kotak-ungu strong { display:block; margin:6px 0; color:#5c4b99; font:700 24px Poppins, sans-serif; }
.penuh-lebar { width:100%; } .susun-tombol { display:grid; gap:10px; } .susun-tombol form { margin:0; }
.catatan-ungu { margin-bottom:18px; padding:14px 18px; border-radius:12px; background:#ebe5f7; color:#5c4b99; font-size:13.5px; }
.total-ungu { display:flex; justify-content:space-between; align-items:center; gap:14px; margin-top:12px; padding:16px 18px; border-radius:10px; background:#f3f0fc; color:#5c4b99; font:500 15px Poppins, sans-serif; } .total-ungu strong { font-size:21px; font-weight:700; }
.baris-tombol { display:flex; flex-wrap:wrap; gap:12px; margin-top:18px; } .baris-tombol .btn { min-width:110px; } .baris-tombol form { margin:0; }
.angka-putih { display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:14px; margin-bottom:18px; } .angka-putih div { padding:16px 18px; border-radius:12px; background:#fff; color:#706987; font-size:12.5px; } .angka-putih strong { display:block; margin-top:8px; color:#5c4b99; font:700 20px Poppins, sans-serif; }
@media (max-width:1000px) { .dua-panel { grid-template-columns:1fr; } }
@media (max-width:900px) { .filter-group, .filter-input, .filter-select { width:100% !important; min-width:0 !important; } .content { padding:20px 16px 36px; } .sidebar { padding-bottom:14px !important; } .sidebar .sidebar-awan { display:none; } }
@media (max-width:860px) { .volunteer-sidebar { width:100% !important; } .volunteer-sidebar .menu > a, .volunteer-sidebar .menu .menu-keluar, .volunteer-sidebar .volunteer-menu-button { min-height:42px !important; padding:10px 14px !important; border-radius:10px !important; } .volunteer-sidebar .menu { padding:0 14px; } .volunteer-sidebar .volunteer-submenu { padding:8px !important; } }
</style>
