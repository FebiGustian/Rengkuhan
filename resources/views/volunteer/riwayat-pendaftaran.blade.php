<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Pendaftaran | Aksiara</title>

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
    margin-bottom: 20px;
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

/* FILTER BOX */
.filter-box {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 14px;
    padding: 16px 20px;
    margin-bottom: 22px;
    box-shadow: 0 3px 12px rgba(60, 45, 110, 0.04);
}

.filter-form {
    display: flex;
    gap: 14px;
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

.filter-select {
    padding: 9px 14px;
    border-radius: 8px;
    border: 1px solid #dcd3ee;
    font-size: 13px;
    color: #3b2a68;
    background: #ffffff;
    outline: none;
    min-width: 200px;
}

.btn-filter {
    padding: 9px 18px;
    background: #867ab9;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.btn-reset {
    padding: 9px 14px;
    border: 1px solid #dcd3ee;
    border-radius: 8px;
    color: #6a5c8e;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

/* LIST ITEM */
.history-item {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 16px;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
    box-shadow: 0 3px 12px rgba(60, 45, 110, 0.04);
}

.status-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
}

.status-lunas { background: #e2f7ec; color: #17834a; }
.btn-detail:disabled { border: 0; background: #d5d0e2; color: #6f6886; cursor: not-allowed; }
.status-ditutup { background: #fde8e8; color: #a32020; }
.status-menunggu { background: #fff3d9; color: #925c04; }

.btn-detail {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 8px;
    background: #867ab9;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s;
}

.btn-detail:hover { background: #6e62a2; }

@media(max-width: 900px) {
    .history-item { flex-direction: column; align-items: flex-start; gap: 14px; }
    .sidebar { position: relative; width: 100%; }
    .main { margin-left: 0; }
}
</style>
    @include('volunteer.partials.sidebar-styles')
</head>

<body>

@include('volunteer.partials.sidebar', ['activeMenu' => 'riwayat', 'activeRiwayat' => 'pendaftaran'])

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            <span>Volunteer / </span> Riwayat Pendaftaran
        </div>

        @include('partials.account-header-actions', ['role' => 'volunteer'])
    </header>

    <div class="content">

        <h1 class="page-title">Riwayat Kegiatan</h1>
        <p class="page-subtitle">Pantau seluruh program kerelawanan yang pernah dan sedang kamu ikuti.</p>

        <!-- TAB SWITCHER FIGMA -->
        <div class="tab-switcher">
            <a href="{{ route('volunteer.riwayat.pendaftaran') }}" class="tab-btn active">
                Riwayat Pendaftaran ({{ $pendaftaranList->count() }})
            </a>
            <a href="{{ route('volunteer.riwayat.pembayaran') }}" class="tab-btn inactive">
                Riwayat Pembayaran Berhasil
            </a>
        </div>

        <!-- FILTER KEGIATAN & STATUS PEMBAYARAN -->
        <div class="filter-box">
            <form method="GET" action="{{ route('volunteer.riwayat.pendaftaran') }}" class="filter-form">
                <div class="filter-group">
                    <label>Filter Kegiatan</label>
                    <select name="kegiatan_id" class="filter-select">
                        <option value="all">Semua Kegiatan</option>
                        @foreach($registeredKegiatan as $keg)
                            <option value="{{ $keg->ID_Kegiatan }}" {{ ($selectedKegiatan ?? '') == $keg->ID_Kegiatan ? 'selected' : '' }}>
                                {{ $keg->Nama_Kegiatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Status Pembayaran</label>
                    <select name="status_pembayaran" class="filter-select">
                        <option value="all">Semua Status</option>
                        <option value="Lunas" {{ ($selectedStatus ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas / Terverifikasi</option>
                        <option value="Menunggu" {{ ($selectedStatus ?? '') == 'Menunggu' ? 'selected' : '' }}>Menunggu Pembayaran / Verifikasi</option>
                    </select>
                </div>

                <button type="submit" class="btn-filter">Terapkan Filter</button>
                <a href="{{ route('volunteer.riwayat.pendaftaran') }}" class="btn-reset">Reset</a>
            </form>
        </div>

        <!-- LIST RIWAYAT -->
        <div>
            @forelse($pendaftaranList as $p)
                @php
                    $keg = $p->kegiatan;
                    $bayar = $p->pembayaran->sortByDesc('ID_Pembayaran')->first();
                    $isLunas = $bayar && $bayar->Status === 'Lunas';
                @endphp
                <div class="history-item">
                    <div style="display: flex; gap: 20px; align-items: center;">
                        <div style="width: 56px; height: 56px; background: #e8e2f6; border-radius: 12px; display: grid; place-items: center; font-size: 24px;">
                            📋
                        </div>
                        <div>
                            <div style="font-size: 11px; font-weight: 700; color: #867ab9; text-transform: uppercase; margin-bottom: 4px;">
                                {{ $keg->Kategori ?? 'Pendidikan' }} · Terdaftar: {{ date('d/m/Y', strtotime($p->Tanggal_Pendaftaran)) }}
                            </div>
                            <h3 style="margin: 0 0 6px; font-size: 16px; font-weight: 800; color: #3b2a68;">
                                {{ $keg->Nama_Kegiatan }}
                            </h3>
                            <div style="font-size: 12.5px; color: #6a5c8e;">
                                📍 {{ $keg->Lokasi ?? 'Semarang' }} · 📅 {{ date('d/m/Y', strtotime($keg->Tanggal_Kegiatan)) }}
                            </div>
                            @if($p->tagihanKedaluwarsa())
                                <div style="margin-top: 5px; font-size: 12.5px; color: #a32020;">Kedaluwarsa karena sudah lewat tanggal kegiatan.</div>
                            @endif
                        </div>
                    </div>

                    <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                        @if($isLunas)
                            <span class="status-badge status-lunas">✓ Pembayaran Lunas</span>
                        @else
                            @php $status = $p->statusVolunteer(); @endphp
                            <span class="status-badge status-{{ $status['warna'] === 'merah' ? 'ditutup' : 'menunggu' }}">{{ $status['teks'] }}</span>
                        @endif

                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('volunteer.kegiatan.detail', $keg->ID_Kegiatan) }}" class="btn-detail" style="background: transparent; color: #55447a; border: 1px solid #dcd3ee;">
                                Detail Kegiatan
                            </a>
                            @if($p->bisaDibayar())
                                <a href="{{ route('volunteer.pembayaran.instruksi', $bayar->ID_Pembayaran) }}" class="btn-detail">
                                    Bayar
                                </a>
                            @elseif($p->tagihanKedaluwarsa())
                                <button class="btn-detail" type="button" disabled title="Kegiatan sudah lewat, jadi tagihan ini tidak bisa dibayar lagi.">Bayar</button>
                            @elseif($bayar && $isLunas)
                                <a href="{{ route('volunteer.pembayaran.sukses', $bayar->ID_Pembayaran) }}" class="btn-detail">
                                    Lihat Nota
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div style="background: #ffffff; border: 1px solid #ebe4f7; border-radius: 16px; padding: 40px; text-align: center; color: #8e82ad;">
                    <div style="font-size: 40px; margin-bottom: 12px;">📁</div>
                    <p style="margin: 0; font-size: 14px;">Belum ada riwayat pendaftaran kegiatan dengan kriteria ini.</p>
                </div>
            @endforelse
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
