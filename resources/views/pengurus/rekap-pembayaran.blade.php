<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rekap Pembayaran | Ranah Rengkuh</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    background: #eaf3ff;
    color: #3b2f66;
}

/* SIDEBAR FIGMA */
.sidebar { position: fixed; inset: 0 auto 0 0; width: 256px; background: #ded7f4; padding: 24px 16px; display: flex; flex-direction: column; z-index: 10; }
.brand { padding: 0 8px 8px; }
.brand img { width: 150px; max-height: 65px; object-fit: contain; }
.brand-label { display: block; font-size: 9px; font-weight: 800; letter-spacing: 1.5px; color: #55447a; margin: 6px 0 16px; text-transform: uppercase; }
.menu { display: flex; flex-direction: column; gap: 6px; }
.menu a { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 10px; color: #55447a; text-decoration: none; font-size: 13px; font-weight: 600; transition: all .2s; }
.menu a:hover, .menu a.active { background: #5d4692; color: white; }
.logout-box { margin-top: 24px; padding-top: 20px; border-top: 1px solid rgba(85, 68, 122, 0.15); margin-bottom: 8px; }
.logout-box button { width: 100%; border: none; background: transparent; color: #55447a; display: flex; align-items: center; gap: 12px; padding: 11px 14px; font-size: 13px; font-weight: 600; cursor: pointer; border-radius: 10px; }
.logout-box button:hover { background: rgba(93, 70, 146, 0.12); }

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

/* 2 KOTAK STATS PEMBAYARAN FIGMA */
.stats-pay-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 22px;
}

.stat-p-box {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 14px;
    padding: 18px 22px;
    box-shadow: 0 2px 10px rgba(60, 45, 110, 0.04);
}

.stat-p-label {
    font-size: 11px;
    color: #8c80a8;
    margin-bottom: 8px;
    font-weight: 600;
}

.stat-p-num {
    font-size: 26px;
    font-weight: 800;
    color: #3b2a68;
}

/* TABLE CARD FIGMA */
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
.status-verifikasi { background: #d7ecff; color: #0c5460; }

.btn-action-verify {
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 6px;
    border: none;
    cursor: pointer;
}

.btn-acc { background: #e2f7ec; color: #17834a; }
.btn-reject { background: #fde8e8; color: #c81e1e; }

@media(max-width: 900px) {
    .stats-pay-grid { grid-template-columns: 1fr; }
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
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            Dashboard
        </a>
        <a href="{{ route('pengurus.kegiatan.index') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            Kelola Kegiatan
        </a>
        <a href="{{ route('pengurus.volunteer.index') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            Kelola Volunteer
        </a>
        <a href="{{ route('pengurus.laporan.pendaftar') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            Laporan Pendaftar
        </a>
        <a href="{{ route('pengurus.rekap.pembayaran') }}" class="active">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
            Rekap Pembayaran
        </a>
        <a href="{{ route('pengurus.coa.index') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            COA (Chart of Accounts)
        </a>
        <a href="{{ route('pengurus.generate.rab.ai') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            Generate RAB AI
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
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Log Out
            </button>
        </form>
    </div>
</aside>

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            <span>Manajemen / </span> Rekap Pembayaran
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

        <h1 class="page-title">Rekap Pembayaran</h1>
        <p class="page-subtitle">Pantau seluruh mutasi dan status pembayaran kegiatan volunteer.</p>

        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 12px 18px; border-radius: 9px; margin-bottom: 18px; font-size: 13px;">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="stats-pay-grid">
            <div class="stat-p-box">
                <div class="stat-p-label">Total dana diterima</div>
                <div class="stat-p-num">Rp{{ number_format($totalDiterima, 0, ',', '.') }}</div>
            </div>
            <div class="stat-p-box">
                <div class="stat-p-label">Total menunggu pembayaran / verifikasi</div>
                <div class="stat-p-num">Rp{{ number_format($totalMenunggu, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- FILTER REKAP PEMBAYARAN -->
        <div style="background: #ffffff; border: 1px solid #ebe4f7; border-radius: 16px; padding: 18px 24px; margin-bottom: 22px; box-shadow: 0 4px 18px rgba(60, 45, 110, 0.04);">
            <form method="GET" action="{{ route('pengurus.rekap.pembayaran') }}" style="display: flex; gap: 14px; align-items: flex-end; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label style="font-size: 12px; font-weight: 700; color: #4b3977;">Pencarian</label>
                    <input type="text" name="search" value="{{ $filterSearch ?? '' }}" placeholder="Cari nama volunteer / kegiatan..." style="padding: 10px 14px; border-radius: 9px; border: 1px solid #dcd3ee; font-size: 13px; color: #3b2a68; outline: none; min-width: 240px;">
                </div>

                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label style="font-size: 12px; font-weight: 700; color: #4b3977;">Status Pembayaran</label>
                    <select name="status" style="padding: 10px 14px; border-radius: 9px; border: 1px solid #dcd3ee; font-size: 13px; color: #3b2a68; outline: none;">
                        <option value="all">Semua Status</option>
                        <option value="Lunas" {{ ($filterStatus ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Menunggu Verifikasi" {{ ($filterStatus ?? '') == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="Menunggu" {{ ($filterStatus ?? '') == 'Menunggu' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                    </select>
                </div>

                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label style="font-size: 12px; font-weight: 700; color: #4b3977;">Metode</label>
                    <select name="metode" style="padding: 10px 14px; border-radius: 9px; border: 1px solid #dcd3ee; font-size: 13px; color: #3b2a68; outline: none;">
                        <option value="all">Semua Metode</option>
                        <option value="QRIS" {{ ($filterMetode ?? '') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                        <option value="Virtual Account BCA" {{ ($filterMetode ?? '') == 'Virtual Account BCA' ? 'selected' : '' }}>VA BCA</option>
                        <option value="Virtual Account Mandiri" {{ ($filterMetode ?? '') == 'Virtual Account Mandiri' ? 'selected' : '' }}>VA Mandiri</option>
                        <option value="GoPay" {{ ($filterMetode ?? '') == 'GoPay' ? 'selected' : '' }}>GoPay</option>
                        <option value="ShopeePay" {{ ($filterMetode ?? '') == 'ShopeePay' ? 'selected' : '' }}>ShopeePay</option>
                    </select>
                </div>

                <button type="submit" style="padding: 10px 20px; background: #867ab9; color: #ffffff; border: none; border-radius: 9px; font-size: 13px; font-weight: 700; cursor: pointer;">
                    Filter
                </button>

                <a href="{{ route('pengurus.rekap.pembayaran') }}" style="padding: 10px 16px; border-radius: 9px; border: 1px solid #dcd3ee; color: #6a5c8e; font-size: 13px; font-weight: 600; text-decoration: none;">
                    Reset
                </a>
            </form>
        </div>

        <div class="table-card">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor Referensi</th>
                            <th>Nama Volunteer</th>
                            <th>Kegiatan</th>
                            <th>Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pembayaranList as $bayar)
                            @php
                                $pendaftaran = $bayar->pendaftaran;
                                $regNo = 'RR-REG-' . date('Ymd', strtotime($pendaftaran->Tanggal_Pendaftaran ?? now())) . '-' . str_pad($pendaftaran->ID_Pendaftaran ?? $bayar->ID_Pembayaran, 3, '0', STR_PAD_LEFT);
                            @endphp
                            <tr>
                                <td><strong>{{ $regNo }}</strong></td>
                                <td>{{ $pendaftaran->volunteer->Nama ?? '-' }}</td>
                                <td>{{ $pendaftaran->kegiatan->Nama_Kegiatan ?? '-' }}</td>
                                <td><strong>Rp{{ number_format($bayar->Nominal, 0, ',', '.') }}</strong></td>
                                <td>{{ $bayar->Metode_Pembayaran ?? 'QRIS' }}</td>
                                <td>
                                    @if($bayar->Status === 'Lunas')
                                        <span class="status-badge status-lunas">Berhasil (Lunas)</span>
                                    @elseif($bayar->Status === 'Menunggu Verifikasi')
                                        <span class="status-badge status-verifikasi">Menunggu Verifikasi</span>
                                    @else
                                        <span class="status-badge status-menunggu">Menunggu Pembayaran</span>
                                    @endif
                                </td>
                                <td>
                                    @if($bayar->Status !== 'Lunas')
                                        <form method="POST" action="{{ route('pengurus.pembayaran.verifikasi', $bayar->ID_Pembayaran) }}" style="display:inline-flex; gap: 4px;">
                                            @csrf
                                            <button type="submit" name="status" value="Lunas" class="btn-action-verify btn-acc">Setujui</button>
                                            <button type="submit" name="status" value="Ditolak" class="btn-action-verify btn-reject">Tolak</button>
                                        </form>
                                    @else
                                        <span style="font-size: 11px; color: #17834a; font-weight: 700;">✓ Terverifikasi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 24px; color: #8e82ad;">
                                    Belum ada transaksi pembayaran.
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



