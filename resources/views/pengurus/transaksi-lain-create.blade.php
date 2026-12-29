@extends('partials.mandala-layout')
@section('judul', ($transaksi ? 'Ubah ' : 'Tambah ').ucfirst($tipe))
@section('remah', 'Transaksi Lain-Lain / '.($transaksi ? 'Ubah ' : 'Tambah ').ucfirst($tipe))
@section('gaya')
.langkah { display:grid; grid-template-columns:repeat(3, 1fr); gap:10px; margin-bottom:26px; }
.langkah div { display:flex; align-items:center; gap:10px; padding-bottom:12px; border-bottom:3px solid #e6e0f0; color:#8b829e; font-size:13px; font-weight:700; }
.langkah b { display:grid; width:30px; height:30px; flex:0 0 30px; place-items:center; border-radius:50%; background:#eeeaf6; }
.langkah .aktif, .langkah .selesai { border-color:#5d4692; color:#3b2a68; } .langkah .aktif b, .langkah .selesai b { background:#5d4692; color:#fff; }
.panel[hidden], [hidden] { display:none !important; }
.kisi { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:16px; } .penuh { grid-column:1 / -1; }
.barang { display:grid; grid-template-columns:2fr 1.2fr .8fr 1.2fr auto; gap:10px; align-items:end; margin-bottom:10px; }
.kaki { display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-top:26px; } .kaki > div { display:flex; flex-wrap:wrap; gap:10px; }
.pratinjau { max-width:100%; max-height:280px; border:1px solid #e5deef; border-radius:12px; }
@media (max-width:760px) { .kisi { grid-template-columns:1fr; } .barang { grid-template-columns:1fr 1fr; padding-bottom:12px; border-bottom:1px solid #ebe4f7; } .langkah div { flex-direction:column; align-items:flex-start; font-size:12px; } }
@endsection
@section('isi')
<a class="back-link" href="{{ route('pengurus.transaksi-lain.index') }}">← Kembali ke Transaksi Lain-Lain</a>
<h1 class="page-title">{{ $transaksi ? 'Ubah' : 'Tambah' }} {{ ucfirst($tipe) }}</h1>
<p class="page-subtitle">Simpan sebagai draf kapan saja. Transaksi baru masuk Jurnal Umum setelah diunggah.</p>
@php $langkah = ['Informasi Dasar', 'Akun COA', 'Unggah Nota']; @endphp
<div class="card">
<div class="langkah">@foreach ($langkah as $i => $judul)<div data-langkah="{{ $i }}"><b>{{ $i + 1 }}</b>{{ $judul }}</div>@endforeach</div>
<form id="form-transaksi" method="POST" enctype="multipart/form-data" novalidate action="{{ $transaksi ? route('pengurus.transaksi-lain.update', $transaksi->ID_Transaksi_Lain) : route('pengurus.transaksi-lain.store', $tipe) }}">@csrf @if ($transaksi) @method('PUT') @endif
    <section class="panel" data-panel="0"><h2>{{ $langkah[0] }}</h2><div class="kisi">
        <div class="field"><label for="tanggal">Tanggal transaksi *</label><input class="input" id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', $transaksi?->Tanggal->toDateString() ?? today()->toDateString()) }}" required></div>
        <div class="field"><label for="jenis">Jenis {{ $tipe }} *</label><select class="input" id="jenis" name="jenis" required><option value="">Pilih jenis</option>@foreach ($jenisList as $jenis)<option value="{{ $jenis }}" @selected(old('jenis', $transaksi?->Jenis) === $jenis)>{{ $jenis }}</option>@endforeach<option value="__tambah__">+ Tambah jenis baru</option></select></div>
        <div class="field penuh" id="jenis-baru" hidden><label for="nama-jenis">Nama jenis baru</label><div class="aksi-form"><input class="input" id="nama-jenis" maxlength="50"><button class="btn btn-kedua" type="button" id="simpan-jenis">Tambah Jenis</button></div></div>
        <span class="bantuan penuh" id="status-jenis" role="status"></span>
        <div class="penuh" id="bagian-barang" hidden><div id="daftar-barang"></div><button type="button" class="btn btn-kedua" id="tambah-barang">+ Tambah Barang</button></div>
        <div class="field"><label for="nominal">Total (Rp) *</label><input class="input" id="nominal" type="number" min="0.01" step="0.01" name="nominal" value="{{ old('nominal', $transaksi && (float) $transaksi->Nominal > 0 ? (float) $transaksi->Nominal : '') }}" placeholder="Contoh: 250000" required></div>
        <div class="field penuh"><label for="deskripsi">Catatan transaksi</label><textarea class="input" id="deskripsi" name="deskripsi" rows="3" maxlength="1000">{{ old('deskripsi', $transaksi?->Deskripsi) }}</textarea></div>
    </div></section>
    <section class="panel" data-panel="1" hidden><h2>{{ $langkah[1] }}</h2><div class="kisi">
        @foreach (['debit' => ['Debet', $transaksi?->ID_Akun_Debit], 'kredit' => ['Kredit', $transaksi?->ID_Akun_Kredit]] as $sisi => [$judul, $terpilih])
        <div class="field"><label for="id_akun_{{ $sisi }}">Akun {{ mb_strtolower($judul) }} *</label><select class="input" id="id_akun_{{ $sisi }}" name="id_akun_{{ $sisi }}" required><option value="">Pilih akun</option>
            @foreach ($coaList->groupBy('Jenis_Akun') as $jenis => $grup)<optgroup label="{{ $jenis }}">@foreach ($grup as $akun)<option value="{{ $akun->ID_Akun }}" @selected((string) old('id_akun_'.$sisi, $terpilih) === (string) $akun->ID_Akun)>{{ $akun->label }}</option>@endforeach</optgroup>@endforeach
        </select></div>
        @endforeach
        <p class="bantuan penuh">{{ $tipe === 'pemasukan' ? 'Contoh donasi masuk ke kas: debet Kas Operasional, kredit Pendapatan Donasi.' : 'Contoh membeli konsumsi dari kas: debet Beban Logistik & Konsumsi, kredit Kas Operasional.' }}</p>
    </div></section>
    <section class="panel" data-panel="2" hidden><h2>{{ $langkah[2] }}</h2>
        <div class="field"><label for="bukti_nota">Bukti nota {{ $transaksi?->Bukti_Nota ? '' : '*' }}</label><input class="input" id="bukti_nota" type="file" name="bukti_nota" accept=".jpg,.jpeg,.png,.webp,.pdf" @required(! $transaksi?->Bukti_Nota)><span class="bantuan">Format JPG, JPEG, PNG, WEBP, atau PDF. Ukuran maksimal 5 MB.</span>
        @if ($transaksi?->Bukti_Nota)<span class="bantuan">Nota sudah tersimpan. <a href="{{ asset('storage/'.$transaksi->Bukti_Nota) }}" target="_blank" rel="noopener">Buka nota saat ini</a>. Pilih berkas hanya jika ingin menggantinya.</span>@endif
        <img class="pratinjau" id="pratinjau" alt="Pratinjau nota" hidden></div>
    </section>
    <div class="kaki"><button class="btn btn-kedua" type="button" id="kembali">Kembali</button><div><button class="btn btn-kedua" name="aksi" value="draf">Simpan sebagai Draf</button><button class="btn" type="button" id="berikutnya">Berikutnya</button><button class="btn" name="aksi" value="unggah" id="unggah">Unggah Transaksi</button></div></div>
</form></div>
<template id="templat-barang"><div class="barang"><div class="field"><label>Nama barang<input class="input" data-kolom="nama" maxlength="150"></label></div><div class="field"><label>Harga (Rp)<input class="input" data-kolom="harga" type="number" min="0.01" step="0.01"></label></div><div class="field"><label>Jumlah<input class="input" data-kolom="qty" type="number" min="1" step="1"></label></div><div class="field"><label>Subtotal<input class="input" data-subtotal readonly tabindex="-1"></label></div><button type="button" class="btn btn-bahaya" data-hapus>Hapus</button></div></template>
@endsection
@section('skrip')
<script>
const $ = (id) => document.getElementById(id);
const form = $('form-transaksi'), panels = [...document.querySelectorAll('[data-panel]')], daftar = $('daftar-barang'), bisaAcara = @js($tipe === 'pengeluaran');
let langkah = 0;
let yakin = false;
window.addEventListener('pageshow', () => { yakin = false; });
function tampilkan(n) {
    langkah = n;
    panels.forEach((p, i) => p.hidden = i !== n);
    document.querySelectorAll('[data-langkah]').forEach((el, i) => { el.classList.toggle('aktif', i === n); el.classList.toggle('selesai', i < n); });
    $('kembali').style.visibility = n ? 'visible' : 'hidden';
    $('berikutnya').hidden = n === panels.length - 1;
    $('unggah').hidden = n !== panels.length - 1;
}
function periksa(n) {
    $('id_akun_kredit').setCustomValidity($('id_akun_kredit').value && $('id_akun_kredit').value === $('id_akun_debit').value ? 'Akun debet dan akun kredit harus berbeda.' : '');
    $('jenis').setCustomValidity($('jenis').value === '__tambah__' ? 'Tekan Tambah Jenis untuk menyimpan jenis baru.' : ($('jenis').value ? '' : 'Pilih jenis transaksi.'));
    const salah = [...panels[n].querySelectorAll('input, select, textarea')].find((el) => !el.disabled && !el.checkValidity());
    if (salah) { tampilkan(n); salah.reportValidity(); }
    return !salah;
}
$('berikutnya').onclick = () => periksa(langkah) && tampilkan(langkah + 1);
$('kembali').onclick = () => tampilkan(langkah - 1);
form.addEventListener('keydown', (e) => { if (e.key === 'Enter' && e.target.tagName === 'INPUT') { e.preventDefault(); if (e.target.id === 'nama-jenis') $('simpan-jenis').click(); else if (langkah < 2) $('berikutnya').click(); } });
form.addEventListener('submit', (e) => {
    if (e.submitter?.value === 'unggah') {
        if (yakin) return;
        e.preventDefault();
        const tombol = e.submitter;
        if (panels.every((_, i) => periksa(i))) tanyaMandala({ judul: 'Unggah ke Jurnal Umum?', isi: 'Setelah terunggah, transaksi tidak bisa diubah.', iya: 'Iya, unggah' }).then((ok) => { if (ok) { yakin = true; form.requestSubmit(tombol); } });
    } else {
        const wajib = [$('tanggal'), $('jenis')];
        $('jenis').setCustomValidity($('jenis').value && $('jenis').value !== '__tambah__' ? '' : 'Pilih jenis transaksi.');
        const salah = wajib.find((el) => !el.checkValidity());
        if (salah) { e.preventDefault(); tampilkan(0); salah.reportValidity(); }
    }
});
const acara = () => bisaAcara && $('jenis').value.toLowerCase() === 'acara';
function hitung() {
    if (!acara()) return;
    let total = 0;
    daftar.querySelectorAll('.barang').forEach((b, i) => {
        ['nama', 'harga', 'qty'].forEach((k) => b.querySelector(`[data-kolom=${k}]`).name = `items[${i}][${k}]`);
        const sub = b.querySelector('[data-kolom=harga]').value * b.querySelector('[data-kolom=qty]').value;
        b.querySelector('[data-subtotal]').value = sub ? 'Rp' + sub.toLocaleString('id-ID') : '';
        total += sub;
    });
    $('nominal').value = total ? total.toFixed(2).replace(/\.00$/, '') : '';
}
function tambahBarang(isi = {}) {
    if (daftar.children.length >= 50) return;
    const baris = $('templat-barang').content.firstElementChild.cloneNode(true);
    baris.querySelectorAll('[data-kolom]').forEach((el) => el.value = isi[el.dataset.kolom] ?? '');
    daftar.append(baris); hitung();
}
function sesuaikanJenis() {
    $('jenis-baru').hidden = $('jenis').value !== '__tambah__';
    $('bagian-barang').hidden = !acara();
    daftar.querySelectorAll('[data-kolom]').forEach((el) => { el.disabled = !acara(); el.required = acara(); });
    $('nominal').readOnly = acara();
    hitung();
}
Object.values(@js($itemAwal)).forEach(tambahBarang);
$('tambah-barang').onclick = () => { tambahBarang(); sesuaikanJenis(); };
daftar.addEventListener('input', hitung);
daftar.addEventListener('click', (e) => { if (e.target.matches('[data-hapus]') && daftar.children.length > 1) { e.target.closest('.barang').remove(); hitung(); } });
$('jenis').addEventListener('change', sesuaikanJenis);
$('simpan-jenis').onclick = async () => {
    const nama = $('nama-jenis').value.trim();
    if (!nama) { $('status-jenis').textContent = 'Nama jenis wajib diisi.'; return; }
    try {
        const res = await fetch(@js(route('pengurus.transaksi-lain.jenis.store', $tipe)), { method: 'POST', headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': form.elements._token.value }, body: JSON.stringify({ nama }) });
        const hasil = await res.json();
        if (!res.ok) throw new Error(hasil.message);
        if (![...$('jenis').options].some((o) => o.value === hasil.nama)) $('jenis').add(new Option(hasil.nama, hasil.nama), $('jenis').options.length - 1);
        $('jenis').value = hasil.nama; $('nama-jenis').value = '';
        $('status-jenis').textContent = hasil.sudah_ada ? 'Jenis tersebut sudah tersedia.' : 'Jenis berhasil ditambahkan.';
        sesuaikanJenis();
    } catch (galat) { $('status-jenis').textContent = galat.message || 'Jenis baru gagal ditambahkan.'; }
};
$('bukti_nota').addEventListener('change', (e) => {
    const f = e.target.files[0], gambar = f?.type.startsWith('image/');
    e.target.setCustomValidity(f && f.size > 5 * 1024 * 1024 ? 'Ukuran nota maksimal 5 MB.' : '');
    $('pratinjau').hidden = !gambar;
    if (gambar) $('pratinjau').src = URL.createObjectURL(f);
});
sesuaikanJenis();
tampilkan(@js($errors->hasAny(['tanggal', 'jenis', 'nominal', 'deskripsi', 'items*']) ? 0 : ($errors->hasAny(['id_akun_debit', 'id_akun_kredit']) ? 1 : ($errors->has('bukti_nota') ? 2 : 0))));
</script>
@endsection
