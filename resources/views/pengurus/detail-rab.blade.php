@extends('partials.mandala-layout')
@section('judul', 'Detail RAB')
@section('remah', 'Detail RAB Tersimpan')
@section('isi')
<h1 class="page-title">Detail RAB</h1><p class="page-subtitle">{{ $rab->kegiatan?->Nama_Kegiatan ?? '-' }} • {{ $rab->kegiatan?->Tanggal_Kegiatan?->format('d/m/Y') }} • {{ $rab->kegiatan?->Lokasi ?: '-' }}</p>
<div class="catatan-ungu">RAB tersimpan tanggal {{ $rab->Tanggal->format('d/m/Y') }}.</div>
<div class="card"><h2>Rencana Anggaran Biaya</h2><div class="table-wrap"><table class="data"><thead><tr><th>Nama Kebutuhan</th><th>Akun COA</th><th>Jumlah</th><th>Harga Satuan</th><th class="kanan">Subtotal</th></tr></thead><tbody>
@foreach ($rab->detailRab as $d)<tr><td><strong>{{ $d->Nama_Kebutuhan }}</strong></td><td>{{ $d->coa?->label ?? '-' }}</td><td>{{ $d->Kuantitas }}</td><td>Rp{{ number_format((float) $d->Harga_Satuan, 0, ',', '.') }}</td><td class="kanan">Rp{{ number_format((float) $d->Harga_Satuan * $d->Kuantitas, 0, ',', '.') }}</td></tr>@endforeach
</tbody></table></div><div class="total-ungu">Total anggaran<strong>Rp{{ number_format($rab->detailRab->sum(fn ($d) => (float) $d->Harga_Satuan * $d->Kuantitas), 0, ',', '.') }}</strong></div></div>
<div class="baris-tombol"><a class="btn btn-kedua" href="{{ route('pengurus.rab.edit', $rab->ID_RAB) }}">Ubah RAB</a><a class="btn" href="{{ route('pengurus.rab.excel', $rab->ID_RAB) }}">Ekspor Excel</a><a class="btn btn-kedua" href="{{ route('pengurus.rab.pdf', $rab->ID_RAB) }}" target="_blank">Ekspor PDF</a><a class="btn btn-kedua" href="{{ route('pengurus.generate.rab.ai') }}#daftar-rab">Kembali</a></div>
@endsection
