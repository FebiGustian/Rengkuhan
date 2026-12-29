@extends('partials.mandala-layout')
@section('judul', 'Detail Transaksi')
@section('remah', 'Transaksi Lain-Lain / Detail')
@section('gaya')
.nota { display:block; max-width:100%; max-height:420px; margin-bottom:14px; border:1px solid #e5deef; border-radius:12px; }
@endsection
@section('isi')
<a class="back-link" href="{{ route('pengurus.transaksi-lain.index') }}">← Kembali ke Transaksi Lain-Lain</a>
<div class="title-row"><div><h1 class="page-title">{{ $transaksi->Jenis }}</h1><p class="page-subtitle">{{ ucfirst($transaksi->Tipe) }} tanggal {{ $transaksi->Tanggal->format('d/m/Y') }}</p></div>
    <div class="aksi-form">
    @if ($transaksi->isDraf())
        <a class="btn btn-kedua" href="{{ route('pengurus.transaksi-lain.edit', $transaksi->ID_Transaksi_Lain) }}">Ubah</a>
        <form method="POST" action="{{ route('pengurus.transaksi-lain.destroy', $transaksi->ID_Transaksi_Lain) }}" data-konfirmasi="Kamu yakin mau hapus draf ini?" data-rincian="Data yang sudah dihapus tidak bisa dikembalikan." data-iya="Iya, hapus" data-bahaya>@csrf @method('DELETE')<button class="btn btn-bahaya">Hapus</button></form>
        <form method="POST" action="{{ route('pengurus.transaksi-lain.unggah', $transaksi->ID_Transaksi_Lain) }}" data-konfirmasi="Unggah ke Jurnal Umum?" data-rincian="Setelah terunggah, transaksi tidak bisa diubah." data-iya="Iya, unggah">@csrf @method('PATCH')<button class="btn">Unggah</button></form>
    @else
        <form method="POST" action="{{ route('pengurus.transaksi-lain.koreksi', $transaksi->ID_Transaksi_Lain) }}" data-konfirmasi="Buat koreksi transaksi ini?" data-rincian="Sistem membuat draf baru dengan akun debet dan kredit yang dibalik." data-iya="Iya, buat">@csrf<button class="btn btn-kedua">Buat Koreksi</button></form>
    @endif
    </div></div>
@if ($transaksi->isDraf() && ! $transaksi->siapDiunggah())<div class="pesan pesan-info">Transaksi ini belum lengkap. Isi nominal, akun debet, akun kredit, dan bukti nota sebelum mengunggah.</div>@endif
<div class="card"><h2>Informasi transaksi</h2><dl class="rincian">
    <div><dt>Status</dt><dd><span class="label {{ $transaksi->isDraf() ? 'label-kuning' : 'label-hijau' }}">{{ ucfirst($transaksi->Status) }}</span></dd></div>
    <div><dt>Nominal</dt><dd>Rp{{ number_format((float) $transaksi->Nominal, 0, ',', '.') }}</dd></div>
    <div><dt>Akun debet</dt><dd>{{ $transaksi->akunDebit?->label ?? 'Belum dipilih' }}</dd></div>
    <div><dt>Akun kredit</dt><dd>{{ $transaksi->akunKredit?->label ?? 'Belum dipilih' }}</dd></div>
    <div><dt>Dicatat oleh</dt><dd>{{ $transaksi->mandala?->Nama ?? '-' }}</dd></div>
    <div class="lebar"><dt>Catatan</dt><dd>{{ $transaksi->Deskripsi ?: 'Tidak ada catatan' }}</dd></div>
</dl></div>
@if ($transaksi->daftarBarang()->isNotEmpty())
<div class="card"><h2>Daftar barang</h2><div class="table-wrap"><table class="data"><thead><tr><th>Nama Barang</th><th class="kanan">Harga</th><th>Jumlah</th><th class="kanan">Total</th></tr></thead><tbody>
@foreach ($transaksi->daftarBarang() as $b)<tr><td>{{ $b['nama'] }}</td><td class="kanan">Rp{{ number_format($b['harga'], 0, ',', '.') }}</td><td>{{ $b['qty'] }}</td><td class="kanan">Rp{{ number_format($b['harga'] * $b['qty'], 0, ',', '.') }}</td></tr>@endforeach
</tbody></table></div></div>
@endif
<div class="card"><h2>Bukti nota</h2>
@if ($transaksi->Bukti_Nota)
    @if (! str_ends_with(strtolower($transaksi->Bukti_Nota), '.pdf'))<img class="nota" src="{{ asset('storage/'.$transaksi->Bukti_Nota) }}" alt="Bukti nota transaksi">@endif
    <a class="btn btn-kedua" href="{{ asset('storage/'.$transaksi->Bukti_Nota) }}" target="_blank" rel="noopener">Buka Nota</a>
@else<p class="bantuan">Nota belum dilampirkan.</p>@endif
</div>
@endsection
