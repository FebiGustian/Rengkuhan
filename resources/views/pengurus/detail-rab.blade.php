<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail RAB | Ranah Rengkuh</title>

<style>
* { box-sizing: border-box; }
body {
    margin: 0;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    background: #eef6ff;
    color: #3b2a68;
}
.main {
    min-height: 100vh;
}
.topbar {
    height: 64px;
    background: #a5d3fc;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 32px;
}
.breadcrumb {
    font-size: 14px;
    font-weight: 700;
    color: #3b2a68;
}
.breadcrumb span {
    font-weight: 500;
    color: #55447a;
}
.content {
    padding: 28px 32px 48px;
    max-width: 1100px;
}
.card {
    background: #ffffff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 6px 20px rgba(93, 70, 146, 0.08);
}
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 16px;
    border-radius: 10px;
    background: #f3effb;
    color: #5b3cc4;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 18px;
}
.btn-back:hover {
    background: #e6def8;
}
</style>
@include('partials.mandala-sidebar-consistency')
</head>
<body>

@include('partials.mandala-sidebar')

<main class="main">
    <header class="topbar">
        <div class="breadcrumb">
            <span>Manajemen / Generate RAB AI / </span> Detail RAB
        </div>
        @include('partials.account-header-actions', ['role' => 'mandala'])
    </header>

    <div class="content">
        <a href="{{ route('pengurus.generate.rab.ai') }}" class="btn-back">← Kembali ke Generate RAB AI</a>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px;">
                <div>
                    <h2 style="margin: 0 0 4px; font-size: 20px; color: #3b2a68;">{{ $rab->kegiatan?->Nama_Kegiatan ?? 'Kegiatan #' . $rab->ID_Kegiatan }}</h2>
                    <span style="font-size: 13px; color: #6a5c8e;">Tanggal RAB: {{ \Carbon\Carbon::parse($rab->Tanggal)->format('d M Y') }}</span>
                </div>
            </div>

            <table style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
                <thead>
                    <tr style="border-bottom: 2px solid #dcd2f0; color: #55447a;">
                        <th style="padding: 12px 14px; text-align: left;">Kebutuhan</th>
                        <th style="padding: 12px 14px; text-align: left;">Akun COA</th>
                        <th style="padding: 12px 14px; text-align: right; white-space: nowrap;">Harga Satuan</th>
                        <th style="padding: 12px 14px; text-align: center;">Qty</th>
                        <th style="padding: 12px 14px; text-align: right; white-space: nowrap;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @foreach ($rab->detailRab as $detail)
                        @php
                            $subTotal = (float) $detail->Harga_Satuan * (int) $detail->Kuantitas;
                            $grandTotal += $subTotal;
                        @endphp
                        <tr style="border-bottom: 1px solid #ebe4f7;">
                            <td style="padding: 12px 14px;">{{ $detail->Nama_Kebutuhan }}</td>
                            <td style="padding: 12px 14px;">{{ $detail->coa?->Nama_Akun ?? '-' }}</td>
                            <td style="padding: 12px 14px; text-align: right; white-space: nowrap;">Rp {{ number_format((float) $detail->Harga_Satuan, 0, ',', '.') }}</td>
                            <td style="padding: 12px 14px; text-align: center;">{{ $detail->Kuantitas }}</td>
                            <td style="padding: 12px 14px; text-align: right; white-space: nowrap; font-weight: 600;">Rp {{ number_format($subTotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background: #f2edfc;">
                        <th colspan="4" style="padding: 14px; text-align: right; color: #3b2a68;">Total Anggaran:</th>
                        <th style="padding: 14px; text-align: right; white-space: nowrap; color: #3b2a68;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</main>

</body>
</html>
