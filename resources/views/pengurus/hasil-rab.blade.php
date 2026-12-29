@extends('partials.mandala-layout')
@section('judul', $rab ? 'Ubah RAB' : 'Hasil Rekomendasi RAB')
@section('remah', $rab ? 'Ubah RAB' : 'Hasil Rekomendasi RAB')
@section('gaya')
.tabel-rab td { padding:12px 10px; } .tabel-rab .input { min-height:38px; padding:7px 10px; }
.tampil-saja .hanya-ubah { display:none !important; } .mode-ubah .hanya-tampil { display:none !important; }
.jumlah { display:flex; align-items:center; gap:4px; } .jumlah button { flex:none; width:28px; height:28px; border:1px solid #d9d3ea; border-radius:7px; background:#fff; color:#5c4b99; font-weight:700; cursor:pointer; } .jumlah .input { width:76px; text-align:center; }
@endsection
@section('isi')
<form id="form-rab" class="{{ $rab || $errors->any() ? 'mode-ubah' : 'tampil-saja' }}" method="POST" action="{{ $rab ? route('pengurus.rab.update', $rab->ID_RAB) : route('pengurus.simpan.rekomendasi.rab', $kegiatan->ID_Kegiatan) }}">@csrf @if ($rab) @method('PUT') @endif
<h1 class="page-title"><span class="hanya-tampil">Hasil Rekomendasi RAB</span><span class="hanya-ubah">Ubah RAB</span></h1>
<p class="page-subtitle">{{ $kegiatan->Nama_Kegiatan }} • {{ $kegiatan->Tanggal_Kegiatan->format('d/m/Y') }} • {{ $kegiatan->Lokasi ?: '-' }}</p>
<div class="catatan-ungu" role="status">{{ $pesan ?: 'Periksa dan sesuaikan rincian sebelum menyimpan. Harga dari AI adalah perkiraan.' }}</div>
<div class="card"><h2>Rencana Anggaran Biaya</h2><div class="table-wrap"><table class="data tabel-rab"><thead><tr><th style="min-width:190px">Nama Kebutuhan</th><th style="min-width:200px">Akun COA</th><th>Jumlah</th><th>Harga Satuan</th><th class="kanan">Subtotal</th><th class="hanya-ubah"></th></tr></thead><tbody id="baris-rab">
@foreach ($items as $i => $item)
<tr><td><strong class="hanya-tampil">{{ $item['kebutuhan'] }}</strong><input class="input hanya-ubah" data-kolom="kebutuhan" name="items[{{ $i }}][kebutuhan]" aria-label="Nama kebutuhan" maxlength="150" value="{{ $item['kebutuhan'] }}" required></td>
<td><span class="hanya-tampil">{{ $coaList->firstWhere('ID_Akun', $item['id_akun'])?->label ?? '-' }}</span><select class="input hanya-ubah" data-kolom="id_akun" name="items[{{ $i }}][id_akun]" aria-label="Akun COA" required><option value="">Pilih akun</option>@foreach ($coaList as $akun)<option value="{{ $akun->ID_Akun }}" @selected((string) $akun->ID_Akun === (string) $item['id_akun'])>{{ $akun->label }}</option>@endforeach</select></td>
<td><span class="hanya-tampil">{{ $item['qty'] }}</span><span class="jumlah hanya-ubah"><button type="button" data-ubah="-1" aria-label="Kurangi">−</button><input class="input" data-kolom="qty" type="number" min="1" name="items[{{ $i }}][qty]" aria-label="Jumlah" value="{{ $item['qty'] }}" required><button type="button" data-ubah="1" aria-label="Tambah">+</button></span></td>
<td><span class="hanya-tampil">Rp{{ number_format((float) $item['harga'], 0, ',', '.') }}</span><input class="input hanya-ubah" data-kolom="harga" type="number" min="1" name="items[{{ $i }}][harga]" aria-label="Harga satuan" value="{{ $item['harga'] }}" required></td>
<td class="kanan" data-subtotal></td><td class="hanya-ubah"><button type="button" class="btn btn-bahaya btn-kecil" data-hapus>Hapus</button></td></tr>
@endforeach
</tbody></table></div><button type="button" class="btn btn-kedua hanya-ubah" id="tambah-baris" style="margin-top:12px">+ Tambah Kebutuhan</button>
<div class="total-ungu">Total anggaran<strong id="total-rab"></strong></div></div>
<div class="baris-tombol"><button type="button" class="btn btn-kedua hanya-tampil" id="mulai-ubah">Ubah RAB</button><button class="btn">Simpan RAB</button><a class="btn btn-kedua" href="{{ $rab ? route('pengurus.rab.detail', $rab->ID_RAB) : route('pengurus.generate.rab.ai', ['kegiatan_id' => $kegiatan->ID_Kegiatan]) }}">Kembali</a></div>
</form>
@endsection
@section('skrip')
<script>
const formRab = document.getElementById('form-rab'), barisRab = document.getElementById('baris-rab');
const rupiah = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');
let nomorBaris = barisRab.children.length + 100;
function hitung() {
    let total = 0;
    barisRab.querySelectorAll('tr').forEach((tr) => { const s = tr.querySelector('[data-kolom=harga]').value * tr.querySelector('[data-kolom=qty]').value; total += s; tr.querySelector('[data-subtotal]').textContent = rupiah(s); });
    document.getElementById('total-rab').textContent = rupiah(total);
}
document.getElementById('mulai-ubah').onclick = () => { formRab.className = 'mode-ubah'; window.scrollTo(0, 0); };
document.getElementById('tambah-baris').onclick = () => {
    if (barisRab.children.length >= 20) { galatMandala('Maksimal 20 kebutuhan dalam satu RAB.'); return; }
    const tr = barisRab.lastElementChild.cloneNode(true); nomorBaris++;
    tr.querySelectorAll('[data-kolom]').forEach((el) => { el.name = `items[${nomorBaris}][${el.dataset.kolom}]`; el.value = el.dataset.kolom === 'qty' ? 1 : ''; });
    barisRab.append(tr); tr.querySelector('[data-kolom=kebutuhan]').focus(); hitung();
};
barisRab.addEventListener('input', hitung);
barisRab.addEventListener('click', (e) => {
    if (e.target.matches('[data-ubah]')) { const el = e.target.parentNode.querySelector('input'); el.value = Math.max(1, Number(el.value) + Number(e.target.dataset.ubah)); hitung(); }
    if (e.target.matches('[data-hapus]') && barisRab.children.length > 1) { e.target.closest('tr').remove(); hitung(); }
});
hitung();
</script>
@endsection
