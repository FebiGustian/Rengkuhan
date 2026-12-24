@extends('partials.mandala-layout')
@section('judul', 'Buat RAB dengan AI')
@section('remah', 'Buat RAB dengan AI')
@section('gaya')
.susun { display:grid; gap:16px; }
.kolom-dua { display:grid; gap:16px; }
@endsection
@section('isi')
<h1 class="page-title">Buat RAB dengan AI</h1>
<p class="page-subtitle">Tulis kebutuhan kegiatan, periksa rekomendasinya, lalu simpan ke daftar RAB.</p>
@if ($kesalahan)<div class="pesan pesan-galat" role="alert">{{ $kesalahan }}</div>@endif
@if ($kegiatan)
<div class="dua-panel" style="margin-bottom:18px"><div class="card">
    <form class="susun" method="POST" action="{{ route('pengurus.generate.rab.ai.post') }}" onsubmit="const b=this.querySelector('button'); b.disabled=true; b.textContent='Sedang menyusun RAB...'">@csrf
        <div class="field"><label for="kegiatan_id">Kegiatan</label><select class="input" id="kegiatan_id" name="kegiatan_id">@foreach ($kegiatanList as $k)<option value="{{ $k->ID_Kegiatan }}" data-deskripsi="{{ $k->Deskripsi }}" data-nama="{{ $k->Nama_Kegiatan }}" data-rincian="{{ $k->Kategori."\n".$k->Tanggal_Kegiatan->format('d/m/Y').' • '.($k->Lokasi ?: '-')."\nKuota ".$k->Kuota.' volunteer • '.$k->pendaftaran_count.' pendaftar' }}" @selected($kegiatan->ID_Kegiatan === $k->ID_Kegiatan)>{{ $k->Nama_Kegiatan }} ({{ $k->Tanggal_Kegiatan->format('d/m/Y') }}, kuota {{ $k->Kuota }})</option>@endforeach</select></div>
        <div class="kolom-dua">
            <div class="field"><label for="deskripsi">Deskripsi kebutuhan kegiatan</label><textarea class="input" id="deskripsi" name="deskripsi_kebutuhan" rows="6" maxlength="2000">{{ $deskripsi }}</textarea></div>
            <div class="field"><label for="catatan">Catatan kebutuhan khusus</label><textarea class="input" id="catatan" name="catatan_biaya" rows="6" maxlength="2000" placeholder="Satu kebutuhan per baris, contoh:&#10;Konsumsi: 20 porsi @ 25.000&#10;Bibit pohon: 100 batang @ 8.000&#10;Transportasi: 1 perjalanan">{{ $catatan }}</textarea><span class="bantuan">Catatan ini diprioritaskan. Tulis "@ harga" jika kamu sudah tahu harganya.</span></div>
        </div>
        <div><button class="btn penuh-lebar" type="submit">Buat RAB dengan AI</button></div>
        <p class="bantuan" style="margin:0">Rekomendasi AI bukan anggaran final. Harga dan jumlah kebutuhan tetap perlu diperiksa.</p>
    </form>
</div>
<div class="card"><h3 class="nama-panel" id="info-nama">{{ $kegiatan->Nama_Kegiatan }}</h3><p class="info-panel" id="info-rincian" style="white-space:pre-line">{{ $kegiatan->Kategori."\n".$kegiatan->Tanggal_Kegiatan->format('d/m/Y').' • '.($kegiatan->Lokasi ?: '-')."\nKuota ".$kegiatan->Kuota.' volunteer • '.$kegiatan->pendaftaran_count.' pendaftar' }}</p>
<div class="kotak-ungu" style="margin:0"><h3 style="margin:0 0 8px;color:#5c4b99;font-size:15px">Belum ada rekomendasi</h3>Lengkapi kebutuhan kegiatan, lalu tekan Buat RAB dengan AI untuk melihat rekomendasi anggaran.</div></div></div>
@else
<div class="card kosong">Belum ada kegiatan. Tambahkan kegiatan terlebih dahulu.</div>
@endif
<div class="card" id="daftar-rab"><h2>Daftar RAB Tersimpan</h2>
    <form class="filter-form" method="GET" action="{{ route('pengurus.generate.rab.ai') }}#daftar-rab" style="margin-bottom:18px">
        <div class="field"><label for="filter_kegiatan">Kegiatan</label><select class="input" id="filter_kegiatan" name="filter_kegiatan"><option value="">Semua kegiatan</option>@foreach ($kegiatanList as $k)<option value="{{ $k->ID_Kegiatan }}" @selected(($filter['filter_kegiatan'] ?? '') == $k->ID_Kegiatan)>{{ $k->Nama_Kegiatan }}</option>@endforeach</select></div>
        <div class="field"><label for="tanggal_mulai">Dari tanggal</label><input class="input" id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ $filter['tanggal_mulai'] ?? '' }}"></div>
        <div class="field"><label for="tanggal_selesai">Sampai tanggal</label><input class="input" id="tanggal_selesai" type="date" name="tanggal_selesai" value="{{ $filter['tanggal_selesai'] ?? '' }}"></div>
        <div class="field"><label for="urutan">Urutkan</label><select class="input" id="urutan" name="urutan"><option value="terbaru">Terbaru</option><option value="tertinggi" @selected(($filter['urutan'] ?? '') === 'tertinggi')>Total tertinggi</option><option value="terendah" @selected(($filter['urutan'] ?? '') === 'terendah')>Total terendah</option></select></div>
        <div class="aksi-form"><button class="btn">Terapkan Filter</button><a class="btn btn-kedua" href="{{ route('pengurus.generate.rab.ai') }}#daftar-rab">Reset</a></div>
    </form>
    <div class="table-wrap"><table class="data"><thead><tr><th>Kegiatan</th><th>Tanggal RAB</th><th>Jumlah Item</th><th class="kanan">Total</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($rabTersimpan as $rab)
        <tr><td><strong>{{ $rab->kegiatan?->Nama_Kegiatan ?? '-' }}</strong></td><td>{{ $rab->Tanggal->format('d/m/Y') }}</td><td>{{ $rab->detail_rab_count }}</td><td class="kanan"><strong>Rp{{ number_format((float) $rab->total_anggaran, 0, ',', '.') }}</strong></td>
            <td><div class="aksi"><a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.rab.detail', $rab->ID_RAB) }}">Detail</a><a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.rab.excel', $rab->ID_RAB) }}">Ekspor Excel</a><a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.rab.pdf', $rab->ID_RAB) }}" target="_blank">Ekspor PDF</a></div></td></tr>
    @empty<tr><td colspan="5" class="kosong">Belum ada RAB yang cocok dengan filter ini.</td></tr>@endforelse
    </tbody></table></div>{{ $rabTersimpan->links() }}
</div>
@endsection
@section('skrip')
<script>
const pilihKegiatan = document.getElementById('kegiatan_id');
let deskripsiAwal = pilihKegiatan?.selectedOptions[0].dataset.deskripsi;
pilihKegiatan?.addEventListener('change', () => {
    const kolom = document.getElementById('deskripsi'), baru = pilihKegiatan.selectedOptions[0].dataset.deskripsi;
    if (!kolom.value.trim() || kolom.value.trim() === deskripsiAwal.trim()) kolom.value = baru;
    deskripsiAwal = baru;
    document.getElementById('info-nama').textContent = pilihKegiatan.selectedOptions[0].dataset.nama;
    document.getElementById('info-rincian').textContent = pilihKegiatan.selectedOptions[0].dataset.rincian;
});
</script>
@endsection
