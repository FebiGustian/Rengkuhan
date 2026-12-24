@extends('partials.mandala-layout')
@section('judul', 'Jurnal Umum')
@section('remah', 'Jurnal Umum')
@section('gaya')
.jurnal td { border-bottom:0; vertical-align:top; }
.jurnal tbody { border-bottom:1px solid #e6dff3; }
.jurnal td:nth-child(2) { white-space:nowrap; }
.jurnal .akun-kredit { padding-left:44px; }
.jurnal tfoot td { background:#f3effb; font-weight:800; color:#3b2a68; }
details.pengaturan summary { cursor:pointer; color:#5d4692; font-size:13px; font-weight:700; }
details.pengaturan form { margin-top:14px; }
@endsection
@section('isi')
<h1 class="page-title">Jurnal Umum</h1>
<p class="page-subtitle">Tersusun otomatis dari pembayaran volunteer yang lunas dan transaksi lain-lain yang sudah terunggah.</p>
@if (! $akunPembayaran['debit'] || ! $akunPembayaran['kredit'])
    <div class="pesan pesan-info" role="alert">Pembayaran volunteer belum masuk jurnal karena akun debet dan kreditnya belum dipilih. Atur di bagian "Akun untuk pembayaran volunteer".</div>
@endif
<div class="card">
    <form class="filter-form" method="GET" action="{{ route('pengurus.jurnal-umum.index') }}">
        <div class="field"><label for="search">Pencarian</label><input class="input" id="search" type="search" name="search" value="{{ $filter['search'] ?? '' }}" placeholder="Nomor, keterangan, atau akun"></div>
        <div class="field"><label for="sumber">Sumber</label><select class="input" id="sumber" name="sumber"><option value="">Semua sumber</option><option value="pembayaran" @selected(($filter['sumber'] ?? '') === 'pembayaran')>Pembayaran volunteer</option><option value="transaksi" @selected(($filter['sumber'] ?? '') === 'transaksi')>Transaksi lain-lain</option></select></div>
        <div class="field"><label for="tanggal_mulai">Dari tanggal</label><input class="input" id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ $filter['tanggal_mulai'] ?? '' }}"></div>
        <div class="field"><label for="tanggal_selesai">Sampai tanggal</label><input class="input" id="tanggal_selesai" type="date" name="tanggal_selesai" value="{{ $filter['tanggal_selesai'] ?? '' }}"></div>
        <div class="aksi-form"><button class="btn">Terapkan Filter</button><a class="btn btn-kedua" href="{{ route('pengurus.jurnal-umum.index') }}">Reset</a></div>
    </form>
</div>
<div class="card"><div class="table-wrap"><table class="data jurnal">
    <thead><tr><th>Tanggal</th><th>Nomor</th><th>Akun dan Keterangan</th><th>No Akun</th><th class="kanan">Debet</th><th class="kanan">Kredit</th></tr></thead>
    @forelse ($jurnalList as $j)
        <tbody>
        <tr><td>{{ $j['tanggal']->format('d/m/Y') }}</td><td>@if ($j['url'])<a href="{{ $j['url'] }}" style="color:#5d4692;font-weight:700">{{ $j['nomor'] }}</a>@else<strong>{{ $j['nomor'] }}</strong>@endif</td><td><strong>{{ $j['debit']->Nama_Akun }}</strong></td><td>{{ $j['debit']->No_Akun }}</td><td class="kanan">Rp{{ number_format($j['nominal'], 0, ',', '.') }}</td><td></td></tr>
        <tr><td></td><td></td><td class="akun-kredit">{{ $j['kredit']->Nama_Akun }}<br><span class="bantuan">{{ $j['keterangan'] }}</span></td><td>{{ $j['kredit']->No_Akun }}</td><td></td><td class="kanan">Rp{{ number_format($j['nominal'], 0, ',', '.') }}</td></tr>
        </tbody>
    @empty<tbody><tr><td colspan="6" class="kosong">Belum ada jurnal yang cocok dengan filter ini.</td></tr></tbody>@endforelse
    @if ($jurnalList->total())<tfoot><tr><td colspan="4">Total {{ $jurnalList->total() }} jurnal sesuai filter</td><td class="kanan">Rp{{ number_format($total, 0, ',', '.') }}</td><td class="kanan">Rp{{ number_format($total, 0, ',', '.') }}</td></tr></tfoot>@endif
</table></div>{{ $jurnalList->links() }}</div>
<div class="card"><details class="pengaturan" @if (! $akunPembayaran['debit'] || ! $akunPembayaran['kredit']) open @endif><summary>Akun untuk pembayaran volunteer</summary>
    <form class="filter-form" method="POST" action="{{ route('pengurus.jurnal-umum.akun-pembayaran') }}">@csrf @method('PUT')
        @foreach (['debit' => 'Akun debet (penerima uang)', 'kredit' => 'Akun kredit (pendapatan)'] as $sisi => $judul)
            <div class="field"><label for="id_akun_{{ $sisi }}">{{ $judul }}</label><select class="input" id="id_akun_{{ $sisi }}" name="id_akun_{{ $sisi }}" required><option value="">Pilih akun</option>@foreach ($coaList as $akun)<option value="{{ $akun->ID_Akun }}" @selected($akunPembayaran[$sisi]?->ID_Akun === $akun->ID_Akun)>{{ $akun->label }}</option>@endforeach</select></div>
        @endforeach
        <div class="aksi-form"><button class="btn">Simpan Akun</button></div>
    </form><p class="bantuan">Berlaku untuk semua jurnal pembayaran volunteer, termasuk yang sudah ada.</p></details></div>
@endsection
