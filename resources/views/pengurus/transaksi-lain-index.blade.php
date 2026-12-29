@extends('partials.mandala-layout')
@section('judul', 'Transaksi Lain-Lain')
@section('remah', 'Transaksi Lain-Lain')
@section('gaya')
.tambah { position:relative; } .tambah summary { list-style:none; } .tambah summary::-webkit-details-marker { display:none; }
.tambah div { position:absolute; z-index:5; top:calc(100% + 6px); right:0; min-width:180px; padding:6px; border:1px solid #ebe4f7; border-radius:12px; background:#fff; box-shadow:0 10px 30px #3b2f6620; }
.tambah div a { display:block; padding:10px 12px; border-radius:8px; color:#493b73; font-size:13px; text-decoration:none; } .tambah div a:hover { background:#f2effa; }
.tab { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px; } .tab a { padding:9px 14px; border-radius:9px; background:#f3effb; color:#5d4692; font-size:13px; font-weight:700; text-decoration:none; } .tab a.aktif { background:#5d4692; color:#fff; }
@endsection
@section('isi')
<div class="title-row"><div><h1 class="page-title">Transaksi Lain-Lain</h1><p class="page-subtitle">Catat pemasukan dan pengeluaran di luar pembayaran kegiatan.</p></div>
    <details class="tambah"><summary class="btn">+ Tambah Transaksi</summary><div><a href="{{ route('pengurus.transaksi-lain.create', 'pemasukan') }}">Pemasukan</a><a href="{{ route('pengurus.transaksi-lain.create', 'pengeluaran') }}">Pengeluaran</a></div></details></div>
<div class="card"><form class="filter-form" method="GET" action="{{ route('pengurus.transaksi-lain.index') }}">
    @if ($filters['status'] ?? null)<input type="hidden" name="status" value="{{ $filters['status'] }}">@endif
    <div class="field"><label for="search">Pencarian</label><input class="input" id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Jenis, catatan, atau akun COA"></div>
    <div class="field"><label for="tipe">Tipe</label><select class="input" id="tipe" name="tipe"><option value="">Semua tipe</option><option value="pemasukan" @selected(($filters['tipe'] ?? '') === 'pemasukan')>Pemasukan</option><option value="pengeluaran" @selected(($filters['tipe'] ?? '') === 'pengeluaran')>Pengeluaran</option></select></div>
    <div class="field"><label for="tanggal_mulai">Dari tanggal</label><input class="input" id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ $filters['tanggal_mulai'] ?? '' }}"></div>
    <div class="field"><label for="tanggal_selesai">Sampai tanggal</label><input class="input" id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ $filters['tanggal_selesai'] ?? '' }}"></div>
    <div class="aksi-form"><button class="btn">Terapkan Filter</button><a class="btn btn-kedua" href="{{ route('pengurus.transaksi-lain.index') }}">Reset</a></div>
</form></div>
<div class="card">
    <nav class="tab" aria-label="Status transaksi">
        @foreach (['' => 'Semua ('.($jumlahDraf + $jumlahTerunggah).')', 'draf' => 'Daftar Draf ('.$jumlahDraf.')', 'terunggah' => 'Terunggah ('.$jumlahTerunggah.')'] as $status => $judul)
            <a class="{{ ($filters['status'] ?? '') === $status ? 'aktif' : '' }}" href="{{ route('pengurus.transaksi-lain.index', array_filter([...$filters, 'status' => $status])) }}">{{ $judul }}</a>
        @endforeach
    </nav>
    <div class="table-wrap"><table class="data"><thead><tr><th>Tanggal</th><th>Tipe</th><th>Jenis</th><th class="kanan">Nominal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($transaksiList as $t)
        <tr><td>{{ $t->Tanggal->format('d/m/Y') }}</td><td>{{ ucfirst($t->Tipe) }}</td><td><strong>{{ $t->Jenis }}</strong></td><td class="kanan">Rp{{ number_format((float) $t->Nominal, 0, ',', '.') }}</td>
            <td><span class="label {{ $t->isDraf() ? 'label-kuning' : 'label-hijau' }}">{{ ucfirst($t->Status) }}</span></td>
            <td><div class="aksi"><a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.transaksi-lain.show', $t->ID_Transaksi_Lain) }}">Detail</a>
            @if ($t->isDraf())<a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.transaksi-lain.edit', $t->ID_Transaksi_Lain) }}">Ubah</a>
                <form method="POST" action="{{ route('pengurus.transaksi-lain.destroy', $t->ID_Transaksi_Lain) }}" data-konfirmasi="Kamu yakin mau hapus draf ini?" data-rincian="Data yang sudah dihapus tidak bisa dikembalikan." data-iya="Iya, hapus" data-bahaya>@csrf @method('DELETE')<button class="btn btn-bahaya btn-kecil">Hapus</button></form>@endif</div></td></tr>
    @empty<tr><td colspan="6" class="kosong">Belum ada transaksi yang cocok dengan filter ini.</td></tr>@endforelse
    </tbody></table></div>{{ $transaksiList->links() }}
</div>
@endsection
