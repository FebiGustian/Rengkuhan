<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>RAB {{ $rab->kegiatan?->Nama_Kegiatan }}</title>
<style>
body { max-width:900px; margin:30px auto; padding:0 20px; font-family:'Segoe UI', Arial, sans-serif; color:#2f2354; font-size:13px; }
h1 { font-size:20px; margin:0 0 12px; } p { margin:3px 0; }
table { width:100%; border-collapse:collapse; margin-top:20px; } th, td { padding:8px 10px; border:1px solid #cfc6e3; text-align:left; } th { background:#e9e3f8; print-color-adjust:exact; -webkit-print-color-adjust:exact; } tr { break-inside:avoid; }
.kanan { text-align:right; white-space:nowrap; } .cetak { margin-bottom:24px; padding:10px 16px; border:0; border-radius:8px; background:#5d4692; color:#fff; font-weight:700; cursor:pointer; }
@media print { .cetak { display:none; } body { margin:0; max-width:none; } } @page { size:A4; margin:15mm; }
</style></head><body>
<button class="cetak" onclick="window.print()">Simpan sebagai PDF / Cetak</button>
<h1>Rencana Anggaran Biaya (RAB)</h1>
<p><strong>Kegiatan:</strong> {{ $rab->kegiatan?->Nama_Kegiatan ?? '-' }}</p><p><strong>Tanggal kegiatan:</strong> {{ $rab->kegiatan?->Tanggal_Kegiatan->format('d/m/Y') ?? '-' }}</p><p><strong>Tanggal RAB:</strong> {{ $rab->Tanggal->format('d/m/Y') }}</p>
@include('partials.tabel-rab')
<script>window.addEventListener('load', () => window.print());</script>
</body></html>
