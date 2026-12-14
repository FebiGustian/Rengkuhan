<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Manajemen | Ranah Rengkuh</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    background: #eaf3ff;
    color: #3b2f66;
}

/* SIDEBAR FIGMA PENGURUS 256px */
.sidebar {
    position: fixed;
    inset: 0 auto 0 0;
    width: 256px;
    background: #ded7f4;
    padding: 24px 18px;
    display: flex;
    flex-direction: column;
    z-index: 10;
}

.brand {
    padding: 0 8px 12px;
    text-align: left;
}

.brand img {
    width: 145px;
    max-height: 52px;
    object-fit: contain;
}

.brand-label {
    display: block;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #55447a;
    margin: 6px 0 16px;
    text-transform: uppercase;
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 10px;
    color: #55447a;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 600;
    transition: all .2s;
}

.menu a:hover {
    background: #e8e2f6;
    color: #55447a;
}

.menu a.active {
    background: #867ab9;
    color: #ffffff;
}

.menu a svg {
    width: 19px;
    height: 19px;
    flex-shrink: 0;
}

/* LOGOUT DIPERBAIKI (TIDAK TERLALU BAWAH + PEMBATAS) */
.logout-box { margin-top: 24px;
    padding-top: 16px;
    border-top: 1px solid #c9bee4;
}

.logout-box button {
    width: 100%;
    border: none;
    background: transparent;
    color: #55447a;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 14px;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 10px;
    transition: background .2s;
}

.logout-box button:hover { background: #e8e2f6; }

/* MAIN CONTENT */
.main {
    margin-left: 256px;
    min-height: 100vh;
}

.topbar {
    height: 58px;
    background: #7bbcf5;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 32px;
    color: #2e2154;
    font-size: 13px;
    font-weight: 600;
}

.breadcrumb { color: #2b1d56; }
.breadcrumb span { opacity: 0.7; }

.topbar-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

.user-profile {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: inherit;
    text-decoration: none;
}

.user-avatar {
    width: 30px;
    height: 30px;
    background: #ffffff;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 13px;
    color: #5d4692;
    overflow: hidden;
}

.user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.notification-menu { position: relative; }
.notification-menu summary { list-style: none; cursor: pointer; position: relative; display: grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; color: #3b2a68; }
.notification-menu summary::-webkit-details-marker { display: none; }
.notification-menu summary:hover { background: rgba(255, 255, 255, .3); }
.notification-menu summary svg { width: 20px; height: 20px; }
.notification-count { position: absolute; top: -2px; right: -3px; min-width: 17px; height: 17px; padding: 0 4px; border-radius: 10px; display: grid; place-items: center; background: #a93d5d; color: #fff; font-size: 10px; font-weight: 800; }
.notification-panel { position: absolute; top: calc(100% + 9px); right: 0; z-index: 20; width: min(340px, calc(100vw - 24px)); padding: 12px; border: 1px solid #e4def0; border-radius: 12px; background: #fff; box-shadow: 0 12px 32px rgba(45, 34, 84, .18); color: #3b2f66; }
.notification-panel h3 { margin: 2px 4px 8px; color: #3b2a68; font-size: 14px; }
.notification-item { display: block; width: 100%; padding: 10px; border: 0; border-radius: 8px; background: transparent; color: #4b3d73; text-align: left; cursor: pointer; }
.notification-item:hover { background: #f4f1fb; }
.notification-item.unread { background: #f0edfa; }
.notification-item strong { display: block; font-size: 12px; }
.notification-item span { display: block; margin-top: 3px; font-size: 11px; line-height: 1.4; }
.notification-item time { display: block; margin-top: 5px; color: #887e9d; font-size: 10px; }
.notification-empty { padding: 12px 8px; color: #817693; font-size: 12px;
}

.content {
    padding: 24px 32px 50px;
}

.page-title {
    font-size: 26px;
    font-weight: 800;
    color: #3b2a68;
    margin: 0 0 16px;
}

/* BANNER MANDALA FIGMA */
.hero-banner {
    border-radius: 16px;
    overflow: hidden;
    position: relative;
    padding: 26px 32px;
    background: linear-gradient(135deg, #cde3fa 0%, #a4d2fb 60%, #e2d2f7 100%);
    box-shadow: 0 4px 18px rgba(90, 130, 200, 0.12);
    margin-bottom: 22px;
}

.hero-banner h1 {
    margin: 0 0 8px;
    font-size: 26px;
    font-weight: 800;
    color: #3e2e71;
}

.hero-banner p {
    margin: 0;
    font-size: 13px;
    color: #55447a;
    max-width: 520px;
    line-height: 1.5;
}

/* STATS 4 KOTAK FIGMA */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 22px;
}

.stat-box {
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 2px 10px rgba(60, 45, 110, 0.04);
}

.stat-box.one { background: #e8dffc; }
.stat-box.two { background: #d7ecff; }
.stat-box.three { background: #fff1d4; }
.stat-box.four { background: #ede8f8; }

.stat-label {
    font-size: 11px;
    font-weight: 600;
    color: #6a5a8e;
    margin-bottom: 8px;
}

.stat-num {
    font-size: 26px;
    font-weight: 800;
    color: #3b2a68;
    margin-bottom: 4px;
}

.stat-sub {
    font-size: 11px;
    color: #7d6f9a;
}

/* 2 KOLOM GRID FIGMA */
.dashboard-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.8fr) minmax(320px, 1fr);
    gap: 22px;
}

.card {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 4px 18px rgba(60, 45, 110, 0.04);
    margin-bottom: 22px;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.card-header h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #3b2a68;
}

.card-header a {
    font-size: 12px;
    font-weight: 600;
    color: #5d4692;
    text-decoration: none;
}

.verification-actions {
    display: flex;
    justify-content: center;
    gap: 8px;
}

.mandala-verification .card-header {
    justify-content: flex-start;
    text-align: left;
}

.mandala-verification th,
.mandala-verification td {
    text-align: center;
}

.verification-actions button {
    border: 0;
    border-radius: 7px;
    padding: 7px 11px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.verification-approve { background: #d4edda; color: #155724; }
.verification-reject { background: #f8d7da; color: #721c24; }
.dashboard-feedback { border-radius: 9px; padding: 11px 14px; margin-bottom: 16px; font-size: 13px; }
.dashboard-feedback.success { background: #e3f5e8; color: #22543d; }

/* TABLE PENDAFTARAN TERBARU FIGMA */
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}

td {
    padding: 12px 10px;
    border-bottom: 1px solid #f4f0fb;
    color: #4b3d73;
}

tr:hover td {
    background: #faf8fe;
}

.status-badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
}

.status-terdaftar { background: #e2f7ec; color: #17834a; }
.status-menunggu { background: #fff4d9; color: #925c04; }

/* KARTU KEGIATAN AKAN DATANG KANAN FIGMA */
.coming-kegiatan-box {
    display: flex;
    gap: 12px;
    margin-bottom: 12px;
}

.coming-thumb {
    width: 75px;
    height: 75px;
    border-radius: 10px;
    overflow: hidden;
    background: #3b2a68;
    flex-shrink: 0;
}

.coming-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.coming-info strong {
    display: block;
    font-size: 14px;
    color: #3b2a68;
    margin-bottom: 4px;
}

.coming-info small {
    display: block;
    font-size: 11px;
    color: #7b6f98;
    margin-bottom: 2px;
}

.coming-meta {
    font-size: 11px;
    color: #8b7fa8;
    margin-bottom: 8px;
}

/* RINGKASAN PEMBAYARAN KIRI BAWAH FIGMA */
.pembayaran-summary-grid {
    display: flex;
    justify-content: space-between;
    margin-bottom: 14px;
}

.pembayaran-summary-grid strong {
    font-size: 22px;
    font-weight: 800;
    color: #3b2a68;
    display: block;
    margin-bottom: 4px;
}

.pembayaran-summary-grid span {
    font-size: 12px;
    font-weight: 600;
    color: #55447a;
}

.pembayaran-progress-bg {
    width: 100%;
    height: 8px;
    background: #ebe4f7;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 12px;
}

.pembayaran-progress-fill {
    height: 100%;
    background: #5d4692;
    border-radius: 10px;
}

/* INFORMASI PENTING KANAN BAWAH FIGMA */
.info-penting-box {
    background: #f1edfb;
    border-radius: 14px;
    padding: 18px 20px;
    border: 1px solid #e3daf5;
}

.info-penting-box h4 {
    margin: 0 0 8px;
    font-size: 14px;
    font-weight: 700;
    color: #4b367d;
}

.info-penting-box p {
    margin: 0;
    font-size: 12px;
    line-height: 1.55;
    color: #6c5d8e;
}

@media(max-width: 900px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .dashboard-grid { grid-template-columns: 1fr; }
    .sidebar { position: relative; width: 100%; }
    .main { margin-left: 0; }
}
</style>
    @include('partials.mandala-sidebar-consistency')
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <a href="{{ route('pengurus.dashboard') }}" aria-label="Dashboard Mandala"><img src="{{ asset('images/logo-aksiara.png') }}" alt="Ranah Rengkuh"></a>
        <span class="brand-label">MANAJEMEN · MANDALA</span>
    </div>

    <nav class="menu">
        <a href="{{ route('pengurus.dashboard') }}" class="active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('pengurus.kegiatan.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <span>Kelola Kegiatan</span>
        </a>
        <a href="{{ route('pengurus.volunteer.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <span>Kelola Volunteer</span>
        </a>
        <a href="{{ route('pengurus.laporan.pendaftar') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <span>Laporan Pendaftar</span>
        </a>
        <a href="{{ route('pengurus.rekap.pembayaran') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
            <span>Rekap Pembayaran</span>
        </a>
        <a href="{{ route('pengurus.generate.rab.ai') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            <span>Generate RAB AI</span>
        </a>
        <a href="{{ route('pengurus.coa.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            <span>Kelola Bagan Akun (COA)</span>
        </a>
        <a href="{{ route('pengurus.transaksi-lain.index') }}" class="{{ request()->routeIs('pengurus.transaksi-lain.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 18h7"></path></svg>
            <span>Transaksi Lain-Lain</span>
        </a>
    </nav>
</aside>

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            <span>Manajemen / </span> Dashboard Manajemen
        </div>

        <div class="topbar-right">
            <details class="notification-menu">
                <summary aria-label="Notifikasi" title="Notifikasi">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M10 21h4"></path></svg>
                    @if ($notifikasiBelumDibaca > 0)<span class="notification-count">{{ $notifikasiBelumDibaca > 9 ? '9+' : $notifikasiBelumDibaca }}</span>@endif
                </summary>
                <div class="notification-panel">
                    <h3>Notifikasi</h3>
                    @forelse ($notifikasiList as $notifikasi)
                        <form method="POST" action="{{ route('pengurus.notifikasi.buka', $notifikasi->ID_Notifikasi) }}">
                            @csrf
                            <button type="submit" class="notification-item {{ $notifikasi->Dibaca_Pada ? '' : 'unread' }}">
                                <strong>{{ $notifikasi->Judul }}</strong><span>{{ $notifikasi->Pesan }}</span><time>{{ $notifikasi->created_at->diffForHumans() }}</time>
                            </button>
                        </form>
                    @empty
                        <div class="notification-empty">Belum ada notifikasi pembayaran.</div>
                    @endforelse
                </div>
            </details>
            @include('partials.account-profile-menu', ['role' => 'mandala', 'name' => $nama, 'profile' => $pengurus])
        </div>
    </header>

    <div class="content">

        <h1 class="page-title">Dashboard Manajemen</h1>

        @if (session('success'))
            <div class="dashboard-feedback success">{{ session('success') }}</div>
        @endif

        <!-- HERO BANNER MANDALA FIGMA -->
        <div class="hero-banner">
            <h1>Halo, {{ $nama }}! 👋</h1>
            <p>Selamat datang kembali. Kelola kegiatan, dukung volunteer, dan pantau kontribusi kebaikan dalam satu tempat.</p>
        </div>

        <div class="card mandala-verification">
            <div class="card-header">
                <h3>Verifikasi Permohonan Mandala ({{ $mandalaRequests->count() }})</h3>
            </div>
            @if ($mandalaRequests->isEmpty())
                <div style="color: #8a7fa5; font-size: 12px; text-align: center;">Belum ada permohonan Mandala yang menunggu verifikasi.</div>
            @else
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. Telepon</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mandalaRequests as $mandalaRequest)
                                <tr>
                                    <td>{{ $mandalaRequest->Nama }}</td>
                                    <td>{{ $mandalaRequest->Email }}</td>
                                    <td>{{ $mandalaRequest->No_Telpon ?? '-' }}</td>
                                    <td>
                                        <div class="verification-actions">
                                            <form method="POST" action="{{ route('pengurus.mandala-registration.approve', $mandalaRequest->ID_Mandala) }}" onsubmit="return confirm('Verifikasi permohonan Mandala ini?');">
                                                @csrf
                                                <button type="submit" class="verification-approve">Setujui</button>
                                            </form>
                                            <form method="POST" action="{{ route('pengurus.mandala-registration.reject', $mandalaRequest->ID_Mandala) }}" onsubmit="return confirm('Tolak permohonan Mandala ini?');">
                                                @csrf
                                                <button type="submit" class="verification-reject">Tolak</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- STATS 4 KOTAK FIGMA -->
        <div class="stats-grid">
            <div class="stat-box one">
                <div class="stat-label">Jumlah kegiatan</div>
                <div class="stat-num">{{ $totalKegiatan }}</div>
                <div class="stat-sub">Seluruh kegiatan terkelola</div>
            </div>

            <div class="stat-box two">
                <div class="stat-label">Jumlah volunteer</div>
                <div class="stat-num">{{ $totalVolunteer }}</div>
                <div class="stat-sub">Volunteer terdaftar</div>
            </div>

            <div class="stat-box three">
                <div class="stat-label">Jumlah pendaftaran</div>
                <div class="stat-num">{{ $totalPendaftaran }}</div>
                <div class="stat-sub">Seluruh kegiatan</div>
            </div>

            <div class="stat-box four">
                <div class="stat-label">Penerimaan pembayaran</div>
                <div class="stat-num">Rp{{ number_format($sudahDiterima, 0, ',', '.') }}</div>
                <div class="stat-sub">{{ $pembayaranBerhasilCount }} berhasil · {{ $pembayaranMenungguCount }} menunggu</div>
            </div>
        </div>

        <!-- 2 KOLOM GRID FIGMA -->
        <div class="dashboard-grid">

            <!-- KOLOM KIRI FIGMA -->
            <div class="left-col">

                <!-- PENDAFTARAN TERBARU -->
                <div class="card">
                    <div class="card-header">
                        <h3>Pendaftaran terbaru</h3>
                        <a href="{{ route('pengurus.laporan.pendaftar') }}">Lihat Laporan →</a>
                    </div>

                    @if($pendaftaranTerbaru->isEmpty())
                        <div style="text-align: center; padding: 20px; color: #8a7fa5; font-size: 12px;">
                            Belum ada pendaftaran volunteer yang masuk.
                        </div>
                    @else
                        <table>
                            <tbody>
                                @foreach($pendaftaranTerbaru as $p)
                                    @php
                                        $status = $p->pembayaran->first()->Status ?? 'Menunggu';
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $p->volunteer->Nama ?? '-' }}</strong></td>
                                        <td>{{ $p->kegiatan->Nama_Kegiatan ?? '-' }}</td>
                                        <td style="text-align: right;">
                                            @if($status === 'Lunas')
                                                <span class="status-badge status-terdaftar">Terdaftar</span>
                                            @else
                                                <span class="status-badge status-menunggu">Menunggu pembayaran</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>

                <!-- RINGKASAN PEMBAYARAN -->
                <div class="card">
                    <div class="card-header">
                        <h3>Ringkasan pembayaran</h3>
                    </div>

                    <div class="pembayaran-summary-grid">
                        <div>
                            <strong>Rp{{ number_format($sudahDiterima, 0, ',', '.') }}</strong>
                            <span>Sudah diterima</span>
                        </div>
                        <div style="text-align: right;">
                            <strong style="color: #695a8e;">Rp{{ number_format($menungguPembayaran, 0, ',', '.') }}</strong>
                            <span>Menunggu pembayaran</span>
                        </div>
                    </div>

                    @php
                        $totalSemua = $sudahDiterima + $menungguPembayaran;
                        $persenLunas = $totalSemua > 0 ? round(($sudahDiterima / $totalSemua) * 100) : 0;
                    @endphp
                    <div class="pembayaran-progress-bg">
                        <div class="pembayaran-progress-fill" style="width: {{ $persenLunas }}%;"></div>
                    </div>

                    <a href="{{ route('pengurus.rekap.pembayaran') }}" style="font-size: 12px; font-weight: 600; color: #5d4692; text-decoration: none;">
                        Lihat Rekap Pembayaran →
                    </a>
                </div>

            </div>

            <!-- KOLOM KANAN FIGMA -->
            <div class="right-col">

                <!-- KEGIATAN AKAN DATANG -->
                <div class="card">
                    <div class="card-header">
                        <h3>Kegiatan akan datang</h3>
                    </div>

                    @if($kegiatanAkanDatang)
                        <div class="coming-kegiatan-box">
                            <div class="coming-thumb">
                                @php
                                    $img = $kegiatanAkanDatang->Foto_Kegiatan 
                                        ? asset('storage/' . $kegiatanAkanDatang->Foto_Kegiatan)
                                        : 'https://images.unsplash.com/photo-1542810634-71277d95dcbb?q=80&w=400&auto=format&fit=crop';
                                @endphp
                                <img src="{{ $img }}" alt="{{ $kegiatanAkanDatang->Nama_Kegiatan }}">
                            </div>

                            <div class="coming-info">
                                <strong>{{ $kegiatanAkanDatang->Nama_Kegiatan }}</strong>
                                <small>📅 {{ \Carbon\Carbon::parse($kegiatanAkanDatang->Tanggal_Kegiatan)->translatedFormat('d F Y') }}</small>
                                <small>📍 {{ $kegiatanAkanDatang->Lokasi ?? 'Semarang' }}</small>
                            </div>
                        </div>

                        <div class="coming-meta">
                            {{ $kegiatanAkanDatang->pendaftaran_count }} / {{ $kegiatanAkanDatang->Kuota }} pendaftar • 
                            {{ max(0, $kegiatanAkanDatang->Kuota - $kegiatanAkanDatang->pendaftaran_count) }} tempat tersisa
                        </div>

                        <a href="{{ route('pengurus.kegiatan.index') }}" style="font-size: 12px; font-weight: 600; color: #5d4692; text-decoration: none;">
                            Kelola Kegiatan →
                        </a>
                    @else
                        <div style="font-size: 12px; color: #8a7fa5;">Belum ada kegiatan terdaftar.</div>
                    @endif
                </div>

                <!-- INFORMASI PENTING -->
                <div class="info-penting-box">
                    <h4>Informasi penting</h4>
                    <p>
                        {{ $pembayaranMenungguCount }} pembayaran masih menunggu verifikasi. Pantau rekap pembayaran sebelum kegiatan dimulai.<br><br>
                        Gunakan fitur rekomendasi RAB dengan AI sebelum menyusun anggaran final kegiatan.
                    </p>
                </div>

            </div>

        </div>

    </div>
</main>

</body>
</html>



