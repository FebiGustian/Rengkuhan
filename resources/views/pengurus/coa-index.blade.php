<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bagan Akun (COA) | Ranah Rengkuh</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    background: #eaf3ff;
    color: #3b2f66;
}

/* SIDEBAR FIGMA 256px */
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

.brand { padding: 0 8px 12px; }
.brand img { width: 145px; max-height: 52px; object-fit: contain; }
.brand-label { display: block; font-size: 10px; font-weight: 800; letter-spacing: 1.5px; color: #55447a; margin: 6px 0 16px; text-transform: uppercase; }

.menu { display: flex; flex-direction: column; gap: 6px; }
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

/* LOGOUT DIPERBAIKI */
.logout-box { margin-top: 24px;
    padding-top: 18px;
    border-top: 1px solid rgba(85, 68, 122, 0.15);
    margin-bottom: 6px;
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
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 10px;
    transition: background .2s;
}

.logout-box button:hover { background: rgba(93, 70, 146, 0.12); }
.logout-box button svg { width: 18px; height: 18px; flex-shrink: 0; }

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

/* 2 KOLOM GRID COA */
.coa-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.8fr) minmax(320px, 1fr);
    gap: 24px;
    align-items: start;
}

.table-card, .form-card {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 18px rgba(60, 45, 110, 0.04);
}

.form-card h3 {
    margin: 0 0 16px;
    font-size: 16px;
    font-weight: 700;
    color: #3b2a68;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 14px;
}

.form-group label {
    font-size: 12px;
    font-weight: 700;
    color: #4b387e;
}

.form-input, .form-select {
    width: 100%;
    padding: 11px 14px;
    border-radius: 9px;
    border: 1px solid #dcd3ee;
    font-size: 13px;
    color: #3b2a68;
    background: #ffffff;
    outline: none;
}

.form-input:focus, .form-select:focus {
    border-color: #867ab9;
    box-shadow: 0 0 0 3px #e8e2f6;
}

.btn-primary {
    width: 100%;
    padding: 12px;
    background: #867ab9;
    color: #ffffff;
    border: none;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(134, 122, 185, 0.25);
    transition: background .2s;
}

.btn-primary:hover {
    background: #6e62a2;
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

th:last-child, td:last-child {
    text-align: center;
    white-space: nowrap;
}

tr:hover td { background: #faf9fe; }

.badge-posisi {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
}

.posisi-debit { background: #dceeff; color: #1e40af; }
.posisi-kredit { background: #fff3d9; color: #925c04; }

.btn-delete-sm {
    color: #dc2626;
    background: transparent;
    border: none;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.btn-edit-sm {
    color: #5d4692;
    background: transparent;
    border: none;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    margin-right: 8px;
}

.field-error { color: #b42318; font-size: 12px; }

@media(max-width: 900px) {
    .coa-grid { grid-template-columns: 1fr; }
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
        <a href="{{ route('pengurus.coa.index') }}" class="active">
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
            <span>Manajemen / </span> Bagan Akun (COA)
        </div>

        @include('partials.account-header-actions', ['role' => 'mandala'])
    </header>

    <div class="content">

        <h1 class="page-title">Bagan Akun Keuangan (Chart of Accounts)</h1>
        <p class="page-subtitle">Daftar akun acuan keuangan organisasi yang terintegrasi dengan Rencana Anggaran Biaya (RAB).</p>

        @if(session('success'))
            <div style="background: #e2f7ec; color: #17834a; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13px;">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="coa-grid">

            <!-- DAFTAR COA -->
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Akun</th>
                            <th>Jenis Akun</th>
                            <th>Posisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coaList as $c)
                            <tr>
                                <td><strong>#{{ $c->ID_Akun }}</strong></td>
                                <td>{{ $c->Nama_Akun }}</td>
                                <td>{{ $c->Jenis_Akun }}</td>
                                <td>
                                    <span class="badge-posisi {{ $c->Posisi === 'Debit' ? 'posisi-debit' : 'posisi-kredit' }}">
                                        {{ $c->Posisi }}
                                    </span>
                                </td>
                                <td>
                                    <a class="btn-edit-sm" href="{{ route('pengurus.coa.index', ['edit' => $c->ID_Akun]) }}">Edit</a>
                                    <form method="POST" action="{{ route('pengurus.coa.destroy', $c->ID_Akun) }}" style="display:inline;" onsubmit="return confirm('Hapus akun ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- FORM TAMBAH / EDIT COA -->
            <div class="form-card">
                <h3>{{ $editCoa ? 'Edit Akun COA' : 'Tambah Akun Baru' }}</h3>

                <form method="POST" action="{{ $editCoa ? route('pengurus.coa.update', $editCoa->ID_Akun) : route('pengurus.coa.store') }}">
                    @csrf
                    @if ($editCoa)
                        @method('PUT')
                    @endif
                    <div class="form-group">
                        <label>Nama Akun Keuangan</label>
                        <input type="text" name="nama_akun" class="form-input" value="{{ old('nama_akun', $editCoa?->Nama_Akun) }}" placeholder="Contoh: Akun Operasional" required>
                        @error('nama_akun')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>Jenis / Klasifikasi Akun</label>
                        <select name="jenis_akun" class="form-select" required>
                            <option value="">Pilih klasifikasi</option>
                            @foreach (['Aset', 'Modal', 'Pendapatan'] as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_akun', $editCoa?->Jenis_Akun) === $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                        @error('jenis_akun')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>Posisi Saldo</label>
                        <select name="posisi" class="form-select" required>
                            <option value="">Pilih posisi</option>
                            <option value="Debit" @selected(old('posisi', $editCoa?->Posisi) === 'Debit')>Debit</option>
                            <option value="Kredit" @selected(old('posisi', $editCoa?->Posisi) === 'Kredit')>Kredit</option>
                        </select>
                        @error('posisi')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="btn-primary">{{ $editCoa ? 'Simpan Perubahan' : '+ Simpan Akun COA' }}</button>
                    @if ($editCoa)
                        <a href="{{ route('pengurus.coa.index') }}" style="display:block; margin-top:12px; text-align:center; color:#5d4692; font-size:13px;">Batal edit</a>
                    @endif
                </form>
            </div>

        </div>

    </div>
</main>

</body>
</html>



