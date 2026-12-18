<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Volunteer | Ranah Rengkuh</title>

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
.menu a[href*="transaksi-lain"] { padding: 8px 10px; font-size: 12px; gap: 8px; }
.menu a[href*="transaksi-lain"] svg { width: 16px; height: 16px; flex: 0 0 16px; }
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

/* 3 KOTAK STATS VOLUNTEER FIGMA */
.stats-volunteer-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 22px;
}

.stat-v-box {
    background: #ffffff;
    border: none;
    border-radius: 14px;
    padding: 18px 22px;
    box-shadow: 0 2px 10px rgba(60, 45, 110, 0.04);
}

.stat-v-box.stat-v-total { background: #e8dffc; }
.stat-v-box.stat-v-active { background: #d7ecff; }
.stat-v-box.stat-v-inactive { background: #ede8f8; }
.stat-v-box[class*="stat-v-"] .stat-v-label { color: #55447a; }
.stat-v-box[class*="stat-v-"] .stat-v-num { color: #3b2a68; }

.stat-v-label {
    font-size: 11px;
    color: #8c80a8;
    margin-bottom: 8px;
    font-weight: 600;
}

.stat-v-num {
    font-size: 26px;
    font-weight: 800;
    color: #3b2a68;
}

/* FILTER */
.filter-bar {
    display: flex;
    gap: 14px;
    align-items: flex-end;
    margin-bottom: 22px;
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

.filter-input {
    width: 320px;
    padding: 11px 14px;
    border-radius: 10px;
    border: 1px solid #dcd3ee;
    font-size: 13px;
    background: #ffffff;
    outline: none;
}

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

.status-aktif { color: #17834a; font-weight: 700; }
.status-nonaktif { color: #857b9e; font-weight: 600; }

.footnote-meta {
    font-size: 11px;
    color: #9287ae;
    margin-top: 18px;
}

@media(max-width: 900px) {
    .stats-volunteer-grid { grid-template-columns: 1fr; }
    .filter-input { width: 100%; }
    .sidebar { position: relative; width: 100%; }
    .main { margin-left: 0; }
}
</style>
    @include('partials.mandala-sidebar-consistency')
</head>

<body>

@include('partials.mandala-sidebar')

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            <span>Manajemen / </span> Kelola Volunteer
        </div>

        @include('partials.account-header-actions', ['role' => 'mandala'])
    </header>

    <div class="content">

        <h1 class="page-title">Kelola Volunteer</h1>
        <p class="page-subtitle">Temukan informasi profil dan partisipasi volunteer Ranah Rengkuh.</p>

        <!-- 3 KOTAK STATS VOLUNTEER FIGMA -->
        <div class="stats-volunteer-grid">
            <div class="stat-v-box stat-v-total">
                <div class="stat-v-label">Jumlah volunteer</div>
                <div class="stat-v-num">{{ $totalVolunteer }}</div>
            </div>
            <div class="stat-v-box stat-v-active">
                <div class="stat-v-label">Volunteer aktif</div>
                <div class="stat-v-num">{{ $volunteerAktif }}</div>
            </div>
            <div class="stat-v-box stat-v-inactive">
                <div class="stat-v-label">Volunteer nonaktif</div>
                <div class="stat-v-num">{{ $volunteerNonAktif }}</div>
            </div>
        </div>

        <!-- FILTER PENCARIAN FIGMA -->
        <form method="GET" action="{{ route('pengurus.volunteer.index') }}" class="filter-bar">
            <div class="filter-group">
                <label>Pencarian</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="filter-input" placeholder="Cari nama atau email...">
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select name="status" class="filter-input" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
        </form>

        <!-- TABLE CARD FIGMA -->
        <div class="table-card">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nama volunteer</th>
                            <th>Email</th>
                            <th>Nomor telepon</th>
                            <th>Kegiatan diikuti</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($volunteerList as $vol)
                            @php
                                $aktif = $vol->pendaftaran_count > 0;
                            @endphp
                            <tr>
                                <td><strong>{{ $vol->Nama }}</strong></td>
                                <td>{{ $vol->Email }}</td>
                                <td>{{ $vol->No_Telpon ?? '-' }}</td>
                                <td>{{ $vol->pendaftaran_count }} kegiatan</td>
                                <td>
                                    @if($aktif)
                                        <span class="status-aktif">Aktif</span>
                                    @else
                                        <span class="status-nonaktif">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 24px; color: #8e82ad;">
                                    Belum ada volunteer yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="footnote-meta">
                Data contoh untuk simulasi. Pilih baris untuk meninjau informasi partisipasi volunteer.
            </div>
        </div>

    </div>
</main>

</body>
</html>



