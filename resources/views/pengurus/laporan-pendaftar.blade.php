<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Pendaftar | Ranah Rengkuh</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    background: #eaf3ff;
    color: #3b2f66;
}

/* SIDEBAR FIGMA 256px */
.sidebar { position: fixed; inset: 0 auto 0 0; width: 256px; background: #ded7f4; padding: 24px 18px; display: flex; flex-direction: column; z-index: 10; }
.brand { padding: 0 8px 12px; }
.brand img { width: 145px; max-height: 52px; object-fit: contain; }
.brand-label { display: block; font-size: 10px; font-weight: 800; letter-spacing: 1.5px; color: #55447a; margin: 6px 0 16px; text-transform: uppercase; }
.menu { display: flex; flex-direction: column; gap: 6px; }
.menu a { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: 10px; color: #55447a; text-decoration: none; font-size: 13.5px; font-weight: 600; transition: all .2s; }
.menu a:hover { background: #e8e2f6; color: #55447a; }
.menu a.active { background: #867ab9; color: white; }
.menu a svg { width: 19px; height: 19px; flex-shrink: 0; }
.logout-box { margin-top: 24px; padding-top: 16px; border-top: 1px solid #c9bee4; }
.logout-box button { width: 100%; border: none; background: transparent; color: #55447a; display: flex; align-items: center; gap: 12px; padding: 11px 14px; font-size: 13.5px; font-weight: 600; cursor: pointer; border-radius: 10px; }
.logout-box button:hover { background: #e8e2f6; }

/* MAIN */
.main { margin-left: 256px; min-height: 100vh; }
.topbar { height: 58px; background: #7bbcf5; display: flex; justify-content: space-between; align-items: center; padding: 0 32px; color: #2e2154; font-size: 13px; font-weight: 600; }
.breadcrumb { color: #2b1d56; }
.topbar-right { display: flex; align-items: center; gap: 16px; }
.user-profile { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; }
.user-avatar { width: 30px; height: 30px; background: #ffffff; border-radius: 50%; display: grid; place-items: center; font-size: 13px; color: #5d4692; }

.content { padding: 28px 32px 50px; }
.page-title { font-size: 26px; font-weight: 800; color: #3b2a68; margin: 0 0 6px; }
.page-subtitle { font-size: 13px; color: #6a5c8e; margin: 0 0 24px; }

/* FILTER BAR LENGKAP */
.filter-card {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 16px;
    padding: 20px 24px;
    box-shadow: 0 4px 18px rgba(60, 45, 110, 0.04);
    margin-bottom: 22px;
}

.filter-grid {
    display: flex;
    gap: 16px;
    align-items: flex-end;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.filter-group label {
    font-size: 12px;
    font-weight: 700;
    color: #4b3977;
}

.filter-input, .filter-select {
    padding: 10px 14px;
    border-radius: 9px;
    border: 1px solid #dcd3ee;
    font-size: 13px;
    color: #3b2a68;
    background: #ffffff;
    outline: none;
}

.filter-select { min-width: 220px; }

.btn-filter {
    padding: 10px 20px;
    background: #867ab9;
    color: #ffffff;
    border: none;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s;
}

.btn-filter:hover { background: #6e62a2; }

.btn-pdf {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 20px;
    background: #fff3d9;
    color: #855304;
    border: 1px solid #ffdf99;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s;
    margin-left: auto;
}

.btn-pdf:hover { background: #ffdf99; }

/* TABLE CARD */
.table-card {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 18px rgba(60, 45, 110, 0.04);
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

th {
    background: #f7f5fd;
    color: #554580;
    text-align: left;
    padding: 12px 14px;
    border-bottom: 2px solid #eae2f8;
    font-weight: 700;
}

td {
    padding: 14px;
    border-bottom: 1px solid #f3effb;
    color: #4b3d73;
    vertical-align: middle;
}

tr:hover td { background: #faf9fe; }

.status-badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
}

.status-lunas { background: #e2f7ec; color: #17834a; }
.status-menunggu { background: #fff4d9; color: #925c04; }

.btn-detail {
    color: #867ab9;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}

.btn-detail:hover {
    color: #6e62a2;
}

@media(max-width: 900px) {
    .filter-grid { flex-direction: column; align-items: stretch; }
    .btn-pdf { margin-left: 0; }
    .sidebar { position: relative; width: 100%; }
    .main { margin-left: 0; }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo-aksiara.png') }}" alt="Ranah Rengkuh">
        <span class="brand-label">MANAJEMEN · MANDALA</span>
    </div>

    <nav class="menu">
        <a href="{{ route('pengurus.dashboard') }}">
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
        <a href="{{ route('pengurus.laporan.pendaftar') }}" class="active">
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
    <a href="{{ route('pengurus.profil') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
            <span>Edit Profil Akun</span>
        </a>
    </nav>

    <div class="logout-box">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                <span>Log Out</span>
            </button>
        </form>
    </div>
</aside>

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            <span>Manajemen / </span> Laporan Pendaftar
        </div>

        <div class="topbar-right">
            <span style="font-size: 16px;">🔔</span>
            <div class="user-profile">
                <span class="user-avatar">👤</span>
                <span>{{ strtoupper($nama) }}</span>
            </div>
        </div>
    </header>

    <div class="content">

        <h1 class="page-title">Laporan Pendaftar Kegiatan</h1>
        <p class="page-subtitle">Daftar seluruh volunteer yang mendaftar ke program kerelawanan Ranah Rengkuh.</p>

        <!-- FORM FILTER KEGIATAN & TANGGAL + TOMBOL CETAK PDF -->
        <div class="filter-card">
            <form method="GET" action="{{ route('pengurus.laporan.pendaftar') }}" class="filter-grid">
                <div class="filter-group">
                    <label>Nama Volunteer</label>
                    <input type="text" name="nama_volunteer" value="{{ $namaVolunteer ?? '' }}" class="filter-input" placeholder="Cari nama volunteer...">
                </div>

                <div class="filter-group">
                    <label>Filter Kegiatan</label>
                    <select name="kegiatan_id" class="filter-select">
                        <option value="all">Semua Kegiatan</option>
                        @foreach($kegiatanList as $keg)
                            <option value="{{ $keg->ID_Kegiatan }}" {{ ($selectedKegiatan ?? '') == $keg->ID_Kegiatan ? 'selected' : '' }}>
                                {{ $keg->Nama_Kegiatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate ?? '' }}" class="filter-input">
                </div>

                <div class="filter-group">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate ?? '' }}" class="filter-input">
                </div>

                <button type="submit" class="btn-filter">
                    Terapkan Filter
                </button>

                <a href="{{ route('pengurus.laporan.pendaftar', array_merge(request()->all(), ['print' => 1])) }}" target="_blank" class="btn-pdf">
                    📄 Cetak / Download PDF
                </a>
            </form>
        </div>

        <div class="table-card">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor Pendaftaran</th>
                            <th>Nama Volunteer</th>
                            <th>Kegiatan</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendaftaranList as $p)
                            @php
                                $status = $p->pembayaran->first()->Status ?? 'Menunggu';
                                $regNo = 'RR-REG-' . date('Ymd', strtotime($p->Tanggal_Pendaftaran)) . '-' . str_pad($p->ID_Pendaftaran, 3, '0', STR_PAD_LEFT);
                            @endphp
                            <tr>
                                <td><strong>{{ $regNo }}</strong></td>
                                <td>{{ $p->volunteer->Nama ?? '-' }}</td>
                                <td>{{ $p->kegiatan->Nama_Kegiatan ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->Tanggal_Pendaftaran)->translatedFormat('d M Y') }}</td>
                                <td>
                                    @if($status === 'Lunas')
                                        <span class="status-badge status-lunas">Terdaftar (Lunas)</span>
                                    @else
                                        <span class="status-badge status-menunggu">Menunggu pembayaran</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('pengurus.detail.pendaftar', $p->ID_Pendaftaran) }}" class="btn-detail">Lihat Detail →</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 24px; color: #8e82ad;">
                                    Belum ada data pendaftaran masuk pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

</body>
</html>



