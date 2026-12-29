@extends('partials.mandala-layout')
@section('judul', 'Detail Kegiatan')
@section('remah', 'Kelola Kegiatan / Detail')
@section('gaya')
.tiga-angka { display:flex; justify-content:space-between; margin-bottom:16px; color:#706987; font-size:12.5px; } .tiga-angka strong { display:block; color:#5c4b99; font:700 20px Poppins, sans-serif; }
.foto-kegiatan { display:block; width:100%; max-height:260px; object-fit:cover; border-radius:12px; margin-bottom:20px; }
@endsection
@section('isi')
<h1 class="page-title">Detail Kegiatan</h1><p class="page-subtitle">Tinjau informasi kegiatan dan pantau pendaftar dalam satu halaman.</p>
<div class="dua-panel" style="margin-bottom:18px"><div class="card uraian">
    @if ($kegiatan->fotoUrl())<img class="foto-kegiatan" src="{{ $kegiatan->fotoUrl() }}" alt="Foto {{ $kegiatan->Nama_Kegiatan }}">@else<div class="foto-panel foto-kosong">{{ $kegiatan->Foto_Kegiatan ? 'Berkas foto tidak ditemukan, unggah ulang' : 'Belum ada foto' }}</div>@endif
    <h2 class="nama-panel" style="margin-bottom:6px">{{ $kegiatan->Nama_Kegiatan }}</h2><p style="color:#5c4b99;font-weight:700">{{ $kegiatan->Kategori }}</p>
    <h3>Deskripsi</h3><p>{{ $kegiatan->Deskripsi ?: 'Belum diisi' }}</p>
    <dl class="rincian" style="margin:18px 0"><div><dt>Tanggal</dt><dd>{{ $kegiatan->Tanggal_Kegiatan->format('d/m/Y') }}</dd></div><div><dt>Waktu</dt><dd>{{ $kegiatan->Waktu ?: '-' }}</dd></div><div><dt>Lokasi</dt><dd>{{ $kegiatan->Lokasi ?: '-' }}</dd></div><div><dt>Penyelenggara</dt><dd>{{ $kegiatan->Penyelenggara ?: '-' }}</dd></div><div><dt>Dibuat oleh</dt><dd>{{ $kegiatan->mandala?->Nama ?? '-' }}</dd></div></dl>
    @foreach (['Tujuan' => 'Tujuan kegiatan', 'Aktivitas' => 'Aktivitas volunteer', 'Persyaratan' => 'Persyaratan kegiatan', 'Perlengkapan' => 'Perlengkapan yang dibawa'] as $kolom => $judul)<h3>{{ $judul }}</h3><p>{{ $kegiatan->$kolom ?: 'Belum diisi' }}</p>@endforeach
</div><div class="card"><p class="info-panel" style="margin-bottom:4px">Status kegiatan</p><h3 class="nama-panel" style="font-size:16px !important">{{ $kegiatan->sudahLewat() ? 'Selesai' : 'Aktif' }}</h3>
    <div class="tiga-angka"><div><strong>{{ $kegiatan->Kuota }}</strong>Kuota</div><div><strong>{{ $kegiatan->pendaftaran->count() }}</strong>Pendaftar</div><div><strong>{{ max(0, $kegiatan->Kuota - $kegiatan->pendaftaran->count()) }}</strong>Sisa</div></div>
    <div class="kotak-ungu">Biaya pendaftaran<strong>{{ (float) $kegiatan->Biaya > 0 ? 'Rp'.number_format((float) $kegiatan->Biaya, 0, ',', '.') : 'Gratis' }}</strong></div>
    <div class="susun-tombol"><a class="btn" href="{{ route('pengurus.kegiatan.edit', $kegiatan->ID_Kegiatan) }}">Ubah Kegiatan</a><a class="btn btn-kedua" href="{{ route('pengurus.laporan.pendaftar', ['kegiatan_id' => $kegiatan->ID_Kegiatan]) }}">Buka Laporan Pendaftar</a>
    <form method="POST" action="{{ route('pengurus.kegiatan.destroy', $kegiatan->ID_Kegiatan) }}" data-konfirmasi="Kamu yakin mau hapus kegiatan ini?" data-rincian="Data yang sudah dihapus tidak bisa dikembalikan." data-iya="Iya, hapus" data-bahaya>@csrf @method('DELETE')<button class="btn btn-bahaya penuh-lebar">Hapus Kegiatan</button></form><a class="btn btn-kedua" href="{{ route('pengurus.kegiatan.index') }}">Kembali</a></div>
</div></div>
<div class="card"><h2>Pendaftar ({{ $kegiatan->pendaftaran->count() }})</h2>
    <div class="table-wrap"><table class="data"><thead><tr><th>Nama</th><th>Telepon</th><th>Tanggal Daftar</th><th>Pembayaran</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($kegiatan->pendaftaran as $p)
        @php $bayar = $p->pembayaran->sortByDesc('ID_Pembayaran')->first(); @endphp
        <tr><td><strong>{{ $p->volunteer?->Nama ?? '-' }}</strong></td><td>{{ $p->volunteer?->No_Telpon ?: '-' }}</td><td>{{ $p->Tanggal_Pendaftaran->format('d/m/Y') }}</td>
            <td><span class="label {{ $bayar?->Status === 'Lunas' ? 'label-hijau' : 'label-kuning' }}">{{ $bayar?->Status === 'Lunas' ? 'Lunas' : ($bayar?->Status ?? 'Belum ada tagihan') }}</span></td>
            <td><a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.detail.pendaftar', $p->ID_Pendaftaran) }}">Detail</a></td></tr>
    @empty<tr><td colspan="5" class="kosong">Belum ada volunteer yang mendaftar.</td></tr>@endforelse
    </tbody></table></div>
</div>
<div class="card"><h2>RAB kegiatan</h2>
    <div class="table-wrap"><table class="data"><thead><tr><th>Tanggal RAB</th><th>Jumlah Item</th><th class="kanan">Total</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($rabList as $rab)
        <tr><td>{{ $rab->Tanggal->format('d/m/Y') }}</td><td>{{ $rab->detailRab->count() }}</td><td class="kanan">Rp{{ number_format($rab->detailRab->sum(fn ($d) => (float) $d->Harga_Satuan * $d->Kuantitas), 0, ',', '.') }}</td>
            <td><a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.rab.detail', $rab->ID_RAB) }}">Detail</a></td></tr>
    @empty<tr><td colspan="4" class="kosong">Belum ada RAB untuk kegiatan ini.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
