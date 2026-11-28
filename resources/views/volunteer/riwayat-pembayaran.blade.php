<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Pembayaran Berhasil | Aksiara</title>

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
.brand { padding: 0 8px 18px; }
.brand img { width: 145px; max-height: 52px; object-fit: contain; }
.menu { display: flex; flex-direction: column; gap: 6px; }
.menu a { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: 10px; color: #55447a; text-decoration: none; font-size: 13.5px; font-weight: 600; transition: all .2s; }
.menu a:hover { background: #e8e2f6; color: #55447a; }
.menu a.active { background: #867ab9; color: white; }
.menu a svg { width: 19px; height: 19px; flex-shrink: 0; }

/* DROPDOWN KEGIATAN SIDEBAR */
.menu-dropdown { display: flex; flex-direction: column; }
.menu-dropdown-toggle { display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 10px; color: #55447a; font-size: 13.5px; font-weight: 600; cursor: pointer; transition: all .2s; }
.menu-dropdown-toggle:hover { background: #e8e2f6; }
.menu-dropdown-items { display: none; flex-direction: column; gap: 4px; padding-left: 20px; margin-top: 4px; }
.menu-dropdown.open .menu-dropdown-items { display: flex; }
.menu-dropdown-toggle .arrow-icon { font-size: 10px; transition: transform 0.25s ease; }
.menu-dropdown.open .menu-dropdown-toggle .arrow-icon { transform: rotate(180deg); }
.menu-dropdown-items a { padding: 9px 12px; font-size: 12.5px; border-radius: 8px; color: #55447a; display: flex; align-items: center; gap: 8px; }
.menu-dropdown-items a:hover, .menu-dropdown-items a.active { background: #867ab9; color: white; }

.logout-box { margin-top: 24px; padding-top: 16px; border-top: 1px solid rgba(85, 68, 122, 0.2); }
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

/* TAB SWITCHER */
.tab-switcher {
    display: flex;
    gap: 10px;
    margin-bottom: 22px;
}

.tab-btn {
    padding: 10px 20px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: all .2s;
}

.tab-btn.active {
    background: #867ab9;
    color: #ffffff;
}

.tab-btn.inactive {
    background: #ffffff;
    color: #6a5a8e;
    border: 1px solid #dcd3ee;
}

.tab-btn.inactive:hover {
    background: #e8e2f6;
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

.status-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
    background: #e2f7ec;
    color: #17834a;
}

.btn-struk {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 8px;
    background: #867ab9;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s;
}

.btn-struk:hover { background: #6e62a2; }

@media(max-width: 900px) {
    .sidebar { position: relative; width: 100%; }
    .main { margin-left: 0; }
}
</style>
    @include('volunteer.partials.sidebar-styles')
</head>

<body>

@include('volunteer.partials.sidebar', ['activeMenu' => 'riwayat', 'activeRiwayat' => 'pembayaran'])

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            <span>Volunteer / </span> Riwayat Pembayaran Berhasil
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

        <h1 class="page-title">Riwayat Pembayaran</h1>
        <p class="page-subtitle">Daftar transaksi pendaftaran kegiatan kamu yang sudah berhasil dan lunas.</p>

        <!-- TAB SWITCHER FIGMA -->
        <div class="tab-switcher">
            <a href="{{ route('volunteer.riwayat.pendaftaran') }}" class="tab-btn inactive">
                Riwayat Pendaftaran
            </a>
            <a href="{{ route('volunteer.riwayat.pembayaran') }}" class="tab-btn active">
                Riwayat Pembayaran Berhasil ({{ $pembayaranList->count() }})
            </a>
        </div>

        <div class="table-card">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor Referensi</th>
                            <th>Kegiatan</th>
                            <th>Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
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
                                <td>
                                    <strong>{{ $pendaftaran->kegiatan->Nama_Kegiatan ?? '-' }}</strong><br>
                                    <small style="color: #7a6e9a;">{{ date('d M Y', strtotime($pendaftaran->kegiatan->Tanggal_Kegiatan ?? now())) }}</small>
                                </td>
                                <td><strong style="color: #17834a;">Rp{{ number_format($bayar->Nominal, 0, ',', '.') }}</strong></td>
                                <td>{{ $bayar->Metode_Pembayaran ?? 'QRIS' }}</td>
                                <td>
                                    <span class="status-badge">✓ {{ $bayar->Status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('volunteer.pembayaran.sukses', $bayar->ID_Pembayaran) }}" class="btn-struk">
                                        Lihat Struk
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 36px; color: #8e82ad;">
                                    Belum ada transaksi pembayaran yang berhasil / lunas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<script>
function toggleKegiatanDropdown(e) {
    e.stopPropagation();
    document.getElementById('kegiatanDropdown').classList.toggle('open');
}
document.addEventListener('click', function(e) {
    var dd = document.getElementById('kegiatanDropdown');
    if (dd && !dd.contains(e.target)) {
        dd.classList.remove('open');
    }
});
</script>

</body>
</html>
