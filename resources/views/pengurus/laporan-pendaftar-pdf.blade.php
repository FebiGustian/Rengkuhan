<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Pendaftar Volunteer - Ranah Rengkuh</title>
<style>
@page {
    size: A4 landscape;
    margin: 1.5cm;
}

body {
    font-family: Arial, sans-serif;
    color: #222;
    margin: 0;
    padding: 20px;
    background: #fff;
    -webkit-print-color-adjust: exact;
}

.header {
    text-align: center;
    border-bottom: 2px solid #5d4692;
    padding-bottom: 14px;
    margin-bottom: 24px;
}

.header h1 {
    margin: 0 0 6px;
    font-size: 20px;
    color: #3b2a68;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.header p {
    margin: 0;
    font-size: 12px;
    color: #666;
}

.meta-box {
    margin-bottom: 18px;
    font-size: 12px;
    line-height: 1.6;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
    margin-bottom: 30px;
}

th, td {
    border: 1px solid #ccc;
    padding: 8px 10px;
    text-align: left;
}

th {
    background: #f2edf9 !important;
    color: #3b2a68;
    font-weight: bold;
}

.ttd-container {
    display: flex;
    justify-content: flex-end;
    margin-top: 40px;
    font-size: 12px;
}

.ttd-box {
    text-align: center;
    width: 200px;
}

.no-print-bar {
    background: #e8e2f6;
    padding: 12px 20px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 8px;
}

.btn-print {
    background: #5d4692;
    color: #fff;
    border: none;
    padding: 8px 18px;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
}

@media print {
    .no-print-bar { display: none; }
}
</style>
</head>
<body>

<div class="no-print-bar">
    <span>Dokumen Laporan Pendaftar Volunteer Ranah Rengkuh</span>
    <div>
        <button onclick="window.print()" class="btn-print">🖨️ Cetak / Simpan sebagai PDF</button>
        <button onclick="window.history.back()" style="padding: 8px 14px; background: #fff; border: 1px solid #ccc; border-radius: 6px; cursor: pointer; margin-left: 6px;">Kembali</button>
    </div>
</div>

<div class="header">
    <h1>Komunitas Ranah Rengkuh</h1>
    <p>Laporan Resmi Pendaftaran Relawan & Volunteer Kegiatan Sosial</p>
</div>

<div class="meta-box">
    <strong>Filter Kegiatan:</strong> {{ $kegiatanTerpilih->Nama_Kegiatan ?? 'Semua Kegiatan' }}<br>
    <strong>Periode Tanggal:</strong> {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }} s/d {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}<br>
    <strong>Dicetak Oleh:</strong> {{ $nama }} (Mandala) pada {{ now()->translatedFormat('d F Y, H:i') }} WIB
</div>

<table>
    <thead>
        <tr>
            <th style="width: 30px;">No</th>
            <th>No. Pendaftaran</th>
            <th>Nama Volunteer</th>
            <th>Email</th>
            <th>No. Telepon / WA</th>
            <th>Nama Kegiatan</th>
            <th>Tgl Daftar</th>
            <th>Biaya</th>
            <th>Status Pembayaran</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pendaftaranList as $idx => $p)
            @php
                $status = $p->pembayaran->first()->Status ?? 'Menunggu';
                $nominal = $p->pembayaran->first()->Nominal ?? 0;
                $regNo = 'RR-REG-' . date('Ymd', strtotime($p->Tanggal_Pendaftaran)) . '-' . str_pad($p->ID_Pendaftaran, 3, '0', STR_PAD_LEFT);
            @endphp
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td><strong>{{ $regNo }}</strong></td>
                <td>{{ $p->volunteer->Nama ?? '-' }}</td>
                <td>{{ $p->volunteer->Email ?? '-' }}</td>
                <td>{{ $p->volunteer->No_Telpon ?? '-' }}</td>
                <td>{{ $p->kegiatan->Nama_Kegiatan ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($p->Tanggal_Pendaftaran)->format('d/m/Y') }}</td>
                <td style="text-align: right;">Rp{{ number_format($nominal, 0, ',', '.') }}</td>
                <td>{{ $status === 'Lunas' ? 'LUNAS (Terverifikasi)' : 'Menunggu' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align: center; padding: 18px;">Tidak ada data pendaftar pada filter ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="ttd-container">
    <div class="ttd-box">
        Semarang, {{ now()->translatedFormat('d F Y') }}<br>
        Koordinator Mandala,<br><br><br><br>
        <strong>( {{ $nama }} )</strong>
    </div>
</div>

</body>
</html>
