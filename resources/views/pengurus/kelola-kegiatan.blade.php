@extends('partials.mandala-layout')
@section('judul', 'Kelola Kegiatan')
@section('remah', 'Kelola Kegiatan')
@section('isi')
<div class="title-row">
    <div><h1 class="page-title">Kelola Kegiatan</h1><p class="page-subtitle">Atur informasi, kuota, dan biaya pendaftaran kegiatan volunteer.</p></div>
    <a href="{{ route('pengurus.kegiatan.tambah') }}" class="btn">+ Tambah Kegiatan</a>
</div>
<div class="card">
    <form method="GET" action="{{ route('pengurus.kegiatan.index') }}" class="filter-form">
        <div class="field"><label for="search">Pencarian</label><input class="input" id="search" type="search" name="search" value="{{ $filter['search'] ?? '' }}" placeholder="Cari nama kegiatan"></div>
        <div class="field"><label for="kegiatan_id">Kegiatan</label>
            <select class="input" id="kegiatan_id" name="kegiatan_id"><option value="">Semua kegiatan</option>
                @foreach ($semuaKegiatan as $k)<option value="{{ $k->ID_Kegiatan }}" @selected(($filter['kegiatan_id'] ?? '') == $k->ID_Kegiatan)>{{ $k->Nama_Kegiatan }}</option>@endforeach
            </select></div>
        <div class="field"><label for="kategori">Program</label>
            <select class="input" id="kategori" name="kategori"><option value="">Semua program</option>
                @foreach ($programList as $program)<option value="{{ $program }}" @selected(($filter['kategori'] ?? '') === $program)>{{ $program }}</option>@endforeach
            </select></div>
        <div class="field"><label for="tanggal_mulai">Dari tanggal</label><input class="input" id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ $filter['tanggal_mulai'] ?? '' }}"></div>
        <div class="field"><label for="tanggal_selesai">Sampai tanggal</label><input class="input" id="tanggal_selesai" type="date" name="tanggal_selesai" value="{{ $filter['tanggal_selesai'] ?? '' }}"></div>
        <div class="aksi-form"><button class="btn" type="submit">Terapkan Filter</button><a class="btn btn-kedua" href="{{ route('pengurus.kegiatan.index') }}">Reset</a></div>
    </form>
</div>
<div class="card">
    <h2>{{ $kegiatanList->total() }} kegiatan</h2>
    <div class="table-wrap"><table class="data">
        <thead><tr><th>Nama Kegiatan</th><th>Program</th><th>Tanggal</th><th>Lokasi</th><th>Kuota</th><th class="kanan">Biaya</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($kegiatanList as $keg)
            <tr>
                <td><strong>{{ $keg->Nama_Kegiatan }}</strong></td>
                <td>{{ $keg->Kategori ?: '-' }}</td>
                <td>{{ $keg->Tanggal_Kegiatan->format('d/m/Y') }}</td>
                <td>{{ $keg->Lokasi ?: '-' }}</td>
                <td>{{ $keg->pendaftaran_count }} / {{ $keg->Kuota }}</td>
                <td class="kanan">{{ (float) $keg->Biaya > 0 ? 'Rp'.number_format((float) $keg->Biaya, 0, ',', '.') : 'Gratis' }}</td>
                <td>@if ($keg->sudahLewat())<span class="label label-abu">Selesai</span>@else<span class="label label-hijau">Aktif</span>@endif</td>
                <td><div class="aksi">
                    <a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.kegiatan.show', $keg->ID_Kegiatan) }}">Detail</a>
                    <a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.kegiatan.edit', $keg->ID_Kegiatan) }}">Ubah</a>
                    <form method="POST" action="{{ route('pengurus.kegiatan.destroy', $keg->ID_Kegiatan) }}" data-konfirmasi="Kamu yakin mau hapus kegiatan ini?" data-rincian="Data yang sudah dihapus tidak bisa dikembalikan." data-iya="Iya, hapus" data-bahaya>@csrf @method('DELETE')<button class="btn btn-bahaya btn-kecil" type="submit">Hapus</button></form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="8" class="kosong">Tidak ada kegiatan yang cocok dengan filter ini.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $kegiatanList->links() }}
</div>
@endsection
