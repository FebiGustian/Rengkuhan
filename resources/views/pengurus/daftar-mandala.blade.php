<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Mandala Terdaftar | Ranah Rengkuh</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    background: #eaf3ff;
    color: #3b2f66;
}

.sidebar { position: fixed; inset: 0 auto 0 0; width: 256px; background: #ded7f4; padding: 24px 16px; display: flex; flex-direction: column; z-index: 10; }
.brand { padding: 0 8px 8px; }
.brand img { width: 150px; max-height: 65px; object-fit: contain; }
.brand-label { display: block; font-size: 10px; font-weight: 800; letter-spacing: 1.5px; color: #55447a; margin: 6px 0 16px; text-transform: uppercase; }
.menu { display: flex; flex-direction: column; gap: 6px; }
.menu a { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 10px; color: #55447a; text-decoration: none; font-size: 13px; font-weight: 600; transition: all .2s; }
.menu a:hover, .menu a.active { background: #5d4692; color: white; }

.main { margin-left: 256px; min-height: 100vh; }
.topbar { height: 58px; background: #7bbcf5; display: flex; justify-content: space-between; align-items: center; padding: 0 32px; color: #2e2154; font-size: 13px; font-weight: 600; }
.breadcrumb { color: #2b1d56; }

.content { padding: 28px 32px 50px; }
.page-title { font-size: 26px; font-weight: 800; color: #3b2a68; margin: 0 0 6px; }
.page-subtitle { font-size: 13px; color: #6a5c8e; margin: 0 0 24px; }

.table-card {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 18px rgba(60, 45, 110, 0.04);
}

table { width: 100%; border-collapse: collapse; font-size: 13px; }
th { text-align: left; padding: 12px; border-bottom: 1.5px solid #ebe4f7; color: #6a5c8e; font-weight: 700; }
td { padding: 12px; border-bottom: 1px solid #f2eef9; color: #3b2f66; }
tr:last-child td { border-bottom: none; }

@media(max-width: 900px) {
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
            <span>Manajemen / </span> Data Mandala
        </div>
        @include('partials.account-header-actions', ['role' => 'mandala'])
    </header>

    <div class="content">
        <h1 class="page-title">Data Mandala Terdaftar</h1>
        <p class="page-subtitle">Daftar seluruh pengurus Mandala yang terdaftar di sistem.</p>

        <div class="table-card">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Jabatan</th>
                            <th>No. Telepon</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mandalaList as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="font-weight: 700; color: #3b2a68;">
                                    {{ $item->Nama }}
                                    @if ($item->ID_Mandala === $mandala->ID_Mandala)
                                        <span style="margin-left: 6px; padding: 2px 8px; border-radius: 999px; background: #ede9fe; color: #5d4692; font-size: 11px; font-weight: 700;">Anda</span>
                                    @endif
                                </td>
                                <td>{{ $item->Email }}</td>
                                <td>{{ $item->Jabatan ?: '-' }}</td>
                                <td>{{ $item->No_Telpon ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: #8c80a8;">Belum ada data mandala terdaftar.</td>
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
