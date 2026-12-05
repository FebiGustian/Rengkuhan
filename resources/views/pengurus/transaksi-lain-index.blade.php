<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Lain-Lain | Ranah Rengkuh</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; background: #eaf3ff; color: #3b2f66; }
        .sidebar { position: fixed; inset: 0 auto 0 0; width: 256px; background: #ded7f4; padding: 24px 18px; display: flex; flex-direction: column; z-index: 10; overflow-y: auto; }
        .brand { padding: 0 8px 12px; }
        .brand img { width: 145px; max-height: 52px; object-fit: contain; }
        .brand-label { display: block; font-size: 10px; font-weight: 800; letter-spacing: 1.5px; color: #55447a; margin: 6px 0 16px; text-transform: uppercase; }
        .menu { display: flex; flex-direction: column; gap: 6px; }
        .menu a { display: flex; align-items: center; gap: 12px; padding: 11px 12px; border-radius: 10px; color: #55447a; text-decoration: none; font-size: 13px; font-weight: 600; }
        .menu a:hover { background: #e8e2f6; }
        .menu a.active { background: #867ab9; color: #fff; }
        .menu svg { width: 18px; height: 18px; flex: 0 0 auto; }
        .logout-box { margin-top: auto; padding-top: 16px; border-top: 1px solid #c9bee4; }
        .logout-box form { display: flex; justify-content: center; }
        .logout-box button { width: 100%; border: none; background: transparent; color: #55447a; display: flex; align-items: center; justify-content: center; gap: 12px; padding: 11px 14px; font-size: 13.5px; font-weight: 600; cursor: pointer; border-radius: 10px; transition: background .2s; }
        .logout-box button svg { width: 18px; height: 18px; }
        .main { margin-left: 256px; min-height: 100vh; }
        .topbar { min-height: 58px; background: #7bbcf5; display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 10px 32px; color: #2e2154; font-size: 13px; font-weight: 600; }
        .user-profile { display: flex; align-items: center; gap: 8px; }
        .user-avatar { width: 30px; height: 30px; background: #fff; border-radius: 50%; display: grid; place-items: center; color: #5d4692; }
        .content { padding: 28px 32px 50px; max-width: 1500px; margin: auto; }
        .title-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 18px; margin-bottom: 22px; }
        .page-title { font-size: 26px; font-weight: 800; color: #3b2a68; margin: 0 0 6px; }
        .subtitle { font-size: 13px; color: #6a5c8e; margin: 0; }
        .add-menu { position: relative; }
        .add-menu summary { list-style: none; cursor: pointer; }
        .add-menu summary::-webkit-details-marker { display: none; }
        .btn-primary { display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: #6e62a2; color: #fff; border: 0; border-radius: 10px; padding: 12px 16px; text-decoration: none; font-size: 13px; font-weight: 700; cursor: pointer; }
        .dropdown { position: absolute; top: calc(100% + 8px); right: 0; z-index: 5; min-width: 190px; padding: 6px; border: 1px solid #ebe4f7; border-radius: 12px; background: #fff; box-shadow: 0 10px 30px #3b2f6620; }
        .dropdown a { display: block; padding: 10px 12px; border-radius: 8px; color: #493b73; text-decoration: none; font-size: 13px; }
        .dropdown a:hover { background: #f2effa; }
        .card { background: #fff; border: 1px solid #ebe4f7; border-radius: 16px; padding: 20px; box-shadow: 0 4px 18px #3c2d6e08; margin-bottom: 18px; }
        .filter-form { display: grid; grid-template-columns: minmax(130px, .8fr) minmax(180px, 1.5fr) repeat(2, minmax(145px, 1fr)) auto auto; gap: 12px; align-items: end; }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label { font-size: 12px; font-weight: 700; color: #4b387e; }
        .input, .select { width: 100%; min-height: 42px; padding: 10px 12px; border: 1px solid #dcd3ee; border-radius: 9px; background: #fff; color: #3b2a68; font: inherit; font-size: 13px; }
        .input:focus, .select:focus { outline: 3px solid #e8e2f6; border-color: #867ab9; }
        .btn-filter, .btn-reset { min-height: 42px; display: inline-flex; align-items: center; justify-content: center; padding: 0 15px; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .btn-filter { border: 0; background: #867ab9; color: #fff; }
        .btn-reset { border: 1px solid #dcd3ee; background: #fff; color: #625481; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 850px; font-size: 13px; }
        th { padding: 12px; text-align: left; white-space: nowrap; background: #f7f5fd; color: #554580; border-bottom: 2px solid #eae2f8; }
        td { padding: 14px 12px; border-bottom: 1px solid #f0ecf7; vertical-align: middle; color: #4b3d73; }
        .badge { display: inline-block; padding: 5px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge-income { background: #e2f5e9; color: #237344; }
        .badge-expense { background: #fff0e5; color: #a64c17; }
        .badge-position { background: #eeeafb; color: #604c99; }
        .receipt { color: #5d4692; font-weight: 700; text-decoration: none; }
        .muted { color: #8b829e; }
        .empty { padding: 42px 16px; text-align: center; color: #766a91; }
        .pagination { margin-top: 18px; }
        .pagination nav > div:first-child { display: none; }
        .pagination nav > div:last-child { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .alert { border-radius: 10px; padding: 12px 15px; margin-bottom: 16px; font-size: 13px; }
        .alert-success { color: #17643a; background: #e4f6eb; }
        @media (max-width: 1050px) { .filter-form { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 760px) { .sidebar { position: relative; width: 100%; max-height: none; } .menu { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); } .main { margin-left: 0; } .topbar { padding: 10px 18px; } .content { padding: 22px 16px 36px; } .title-row { flex-direction: column; } .filter-form { grid-template-columns: 1fr; } }
    </style>
    @include('partials.mandala-sidebar-consistency')
</head>
<body>
<aside class="sidebar">
    <div class="brand"><a href="{{ route('pengurus.dashboard') }}" aria-label="Dashboard Mandala"><img src="{{ asset('images/logo-aksiara.png') }}" alt="Ranah Rengkuh"></a><span class="brand-label">MANAJEMEN · MANDALA</span></div>
    <nav class="menu" aria-label="Navigasi Mandala">
        <a href="{{ route('pengurus.dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><path d="M9 22V12h6v10"></path></svg><span>Dashboard</span></a>
        <a href="{{ route('pengurus.kegiatan.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"></rect><path d="M16 2v4M8 2v4M3 10h18"></path></svg><span>Kelola Kegiatan</span></a>
        <a href="{{ route('pengurus.volunteer.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path></svg><span>Kelola Volunteer</span></a>
        <a href="{{ route('pengurus.laporan.pendaftar') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6M8 13h8M8 17h8"></path></svg><span>Laporan Pendaftar</span></a>
        <a href="{{ route('pengurus.rekap.pembayaran') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2"></rect><path d="M1 10h22"></path></svg><span>Rekap Pembayaran</span></a>
        <a href="{{ route('pengurus.generate.rab.ai') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8l-6.2 3.2L7 14.2 2 9.3l6.9-1L12 2z"></path></svg><span>Generate RAB AI</span></a>
        <a href="{{ route('pengurus.coa.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg><span>Kelola Bagan Akun (COA)</span></a>
        <a href="{{ route('pengurus.transaksi-lain.index') }}" class="active" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 18h7"></path></svg><span>Transaksi Lain-Lain</span></a>
    </nav>
</aside>
<main class="main">
    <header class="topbar"><span>Manajemen / Transaksi Lain-Lain</span>@include('partials.account-header-actions', ['role' => 'mandala'])</header>
    <section class="content">
        @if (session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
        <div class="title-row">
                <div><h1 class="page-title">Transaksi Lain-Lain</h1><p class="subtitle">Catat pemasukan dan pengeluaran di luar pembayaran kegiatan.</p></div>
            <details class="add-menu">
                <summary class="btn-primary">+ Tambah Transaksi</summary>
                <div class="dropdown"><a href="{{ route('pengurus.transaksi-lain.create', 'pemasukan') }}">Pemasukan</a><a href="{{ route('pengurus.transaksi-lain.create', 'pengeluaran') }}">Pengeluaran</a></div>
            </details>
        </div>
        <div class="card">
            <form class="filter-form" method="GET" action="{{ route('pengurus.transaksi-lain.index') }}">
                <div class="field"><label for="tipe">Tipe transaksi</label><select class="select" id="tipe" name="tipe"><option value="">Semua</option><option value="pemasukan" @selected(($filters['tipe'] ?? '') === 'pemasukan')>Pemasukan</option><option value="pengeluaran" @selected(($filters['tipe'] ?? '') === 'pengeluaran')>Pengeluaran</option></select></div>
                <div class="field"><label for="search">Cari transaksi</label><input class="input" id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Jenis, catatan, atau akun COA"></div>
                <div class="field"><label for="tanggal_mulai">Dari tanggal</label><input class="input" id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ $filters['tanggal_mulai'] ?? '' }}"></div>
                <div class="field"><label for="tanggal_selesai">Sampai tanggal</label><input class="input" id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ $filters['tanggal_selesai'] ?? '' }}"></div>
                <button class="btn-filter" type="submit">Terapkan</button>
                <a class="btn-reset" href="{{ route('pengurus.transaksi-lain.index') }}">Reset</a>
            </form>
        </div>
        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Tanggal</th><th>Tipe</th><th>Jenis & Catatan</th><th>Akun COA</th><th>Posisi</th><th>Nominal</th><th>Bukti Nota</th></tr></thead>
                    <tbody>
                    @forelse ($transaksiList as $transaksi)
                        <tr>
                            <td>{{ $transaksi->Tanggal->format('d M Y') }}</td>
                            <td><span class="badge {{ $transaksi->Tipe === 'pemasukan' ? 'badge-income' : 'badge-expense' }}">{{ ucfirst($transaksi->Tipe) }}</span></td>
                            <td>
                                <strong>{{ $transaksi->Jenis }}</strong>
                                @if ($transaksi->items->isNotEmpty())
                                    @foreach ($transaksi->items as $item)
                                        <br><span class="muted">{{ $item->Nama_Barang }} · {{ $item->Qty }} × Rp{{ number_format((float) $item->Harga_Barang, 0, ',', '.') }} = Rp{{ number_format((float) $item->Total, 0, ',', '.') }}</span>
                                    @endforeach
                                @elseif ($transaksi->Nama_Barang)
                                    <br><span class="muted">{{ $transaksi->Nama_Barang }} · {{ $transaksi->Qty }} × Rp{{ number_format((float) $transaksi->Harga_Barang, 0, ',', '.') }}</span>
                                @endif
                                <br><span class="muted">{{ $transaksi->Deskripsi ?: 'Tanpa catatan' }}</span>
                            </td>
                            <td>{{ $transaksi->coa->Nama_Akun }}<br><span class="muted">ID akun {{ $transaksi->ID_Akun }}</span></td>
                            <td><span class="badge badge-position">{{ strtoupper($transaksi->Posisi) }}</span></td>
                            <td><strong>Rp{{ number_format((float) $transaksi->Nominal, 0, ',', '.') }}</strong></td>
                            <td><a class="receipt" href="{{ asset('storage/'.$transaksi->Bukti_Nota) }}" target="_blank" rel="noopener">Lihat nota ↗</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">Belum ada transaksi yang cocok dengan filter ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($transaksiList->hasPages())<div class="pagination">{{ $transaksiList->links() }}</div>@endif
        </div>
    </section>
</main>
</body>
</html>
