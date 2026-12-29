@extends('partials.mandala-layout')
@section('judul', 'Bagan Akun (COA)')
@section('remah', 'Kelola Bagan Akun (COA)')
@section('gaya')
.dua-kolom { display:grid; grid-template-columns:minmax(0,1.8fr) minmax(300px,1fr); gap:20px; align-items:start; }
.susun { display:grid; gap:14px; }
.baris-jenis td { background:#f3effb !important; color:#3b2a68 !important; font-weight:800; }
.daftar-klasifikasi { display:grid; gap:6px; margin:16px 0 0; padding:0; list-style:none; font-size:13px; }
.daftar-klasifikasi li { display:flex; align-items:center; justify-content:space-between; gap:10px; min-height:32px; border-bottom:1px solid #f0ecf7; }
.daftar-klasifikasi form { margin:0; }
.tautan-hapus { border:0; background:none; color:#c02b2b; font:inherit; font-size:12px; font-weight:700; cursor:pointer; }
@media (max-width:1000px) { .dua-kolom { grid-template-columns:minmax(0,1fr); } }
@endsection
@section('isi')
<h1 class="page-title">Bagan Akun (COA)</h1>
<p class="page-subtitle">Daftar akun tersusun menurut jenis: Aset, Utang, Modal, Pendapatan, lalu Beban.</p>
<div class="dua-kolom">
    <div class="card"><div class="table-wrap"><table class="data">
        <thead><tr><th>No Akun</th><th>Nama Akun</th><th>Klasifikasi</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach (\App\Models\KlasifikasiAkun::JENIS as $jenis => $angka)
            <tr class="baris-jenis"><td colspan="4">{{ $angka }}. {{ $jenis }}</td></tr>
            @forelse ($akunPerJenis->get($jenis, collect()) as $akun)
                <tr><td><strong>{{ $akun->No_Akun }}</strong></td>
                    <td>{{ $akun->Nama_Akun }} @if ($akun->Peran)<br><span class="label label-abu">Jurnal pembayaran volunteer</span>@endif</td>
                    <td>{{ $akun->klasifikasi?->Nomor }} {{ $akun->klasifikasi?->Nama }}</td>
                    <td><div class="aksi"><a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.coa.index', ['edit' => $akun->ID_Akun]) }}#form-akun">Ubah</a>
                        <form method="POST" action="{{ route('pengurus.coa.destroy', $akun->ID_Akun) }}" data-konfirmasi="Kamu yakin mau hapus akun ini?" data-rincian="Data yang sudah dihapus tidak bisa dikembalikan." data-iya="Iya, hapus" data-bahaya>@csrf @method('DELETE')<button class="btn btn-bahaya btn-kecil">Hapus</button></form></div></td></tr>
            @empty<tr><td colspan="4" class="bantuan">Belum ada akun {{ mb_strtolower($jenis) }}.</td></tr>@endforelse
        @endforeach
        </tbody>
    </table></div></div>
    <div>
        <div class="card" id="form-akun"><h2>{{ $editCoa ? 'Ubah Akun' : 'Tambah Akun' }}</h2>
            <form class="susun" method="POST" action="{{ $editCoa ? route('pengurus.coa.update', $editCoa->ID_Akun) : route('pengurus.coa.store') }}">@csrf @if ($editCoa) @method('PUT') @endif
                <div class="field"><label for="id_klasifikasi">Klasifikasi akun</label>
                    <select class="input" id="id_klasifikasi" name="id_klasifikasi" required><option value="">Pilih klasifikasi</option>
                    @foreach ($klasifikasiList->groupBy('Jenis') as $jenis => $grup)<optgroup label="{{ $jenis }}">
                        @foreach ($grup as $k)<option value="{{ $k->ID_Klasifikasi }}" data-nomor="{{ $k->nomorAkunBerikutnya() }}" @selected(old('id_klasifikasi', $editCoa?->ID_Klasifikasi) == $k->ID_Klasifikasi)>{{ $k->Nomor }} {{ $k->Nama }}</option>@endforeach
                    </optgroup>@endforeach
                    </select>@error('id_klasifikasi')<span class="field-error">{{ $message }}</span>@enderror</div>
                <div class="field"><label for="no_akun">Nomor akun</label><input class="input" id="no_akun" name="no_akun" inputmode="numeric" maxlength="10" value="{{ old('no_akun', $editCoa?->No_Akun) }}" placeholder="Terisi otomatis, contoh 111"><span class="bantuan">Terisi otomatis setelah klasifikasi dipilih.</span>@error('no_akun')<span class="field-error">{{ $message }}</span>@enderror</div>
                <div class="field"><label for="nama_akun">Nama akun</label><input class="input" id="nama_akun" name="nama_akun" maxlength="100" value="{{ old('nama_akun', $editCoa?->Nama_Akun) }}" placeholder="Contoh: Kas Operasional" required>@error('nama_akun')<span class="field-error">{{ $message }}</span>@enderror</div>
                <div class="aksi-form"><button class="btn">{{ $editCoa ? 'Simpan Perubahan' : 'Simpan Akun' }}</button>@if ($editCoa)<a class="btn btn-kedua" href="{{ route('pengurus.coa.index') }}">Batal</a>@endif</div>
            </form>
        </div>
        <div class="card"><h2>Tambah Klasifikasi Akun</h2>
            <form class="susun" method="POST" action="{{ route('pengurus.coa.klasifikasi.store') }}">@csrf
                <div class="field"><label for="jenis">Jenis akun</label><select class="input" id="jenis" name="jenis" required>@foreach (\App\Models\KlasifikasiAkun::JENIS as $jenis => $angka)<option value="{{ $jenis }}" @selected(old('jenis') === $jenis)>{{ $angka }}. {{ $jenis }}</option>@endforeach</select></div>
                <div class="field"><label for="nama">Nama klasifikasi</label><input class="input" id="nama" name="nama" maxlength="100" value="{{ old('nama') }}" placeholder="Contoh: Aset Tetap" required></div>
                <div class="field"><label for="nomor">Nomor klasifikasi</label><input class="input" id="nomor" name="nomor" inputmode="numeric" maxlength="2" value="{{ old('nomor') }}" placeholder="Contoh: 13" required><span class="bantuan">Dua angka, diawali angka jenis akunnya. Akun di dalamnya otomatis bernomor 131, 132, dan seterusnya.</span></div>
                @if ($errors->klasifikasi->any())<span class="field-error">{{ $errors->klasifikasi->first() }}</span>@endif
                <button class="btn">Simpan Klasifikasi</button>
            </form>
            <ul class="daftar-klasifikasi">@foreach ($klasifikasiList as $k)<li><span><strong>{{ $k->Nomor }}</strong> {{ $k->Nama }}</span>@if ($k->akun->isEmpty())<form method="POST" action="{{ route('pengurus.coa.klasifikasi.destroy', $k->ID_Klasifikasi) }}" data-konfirmasi="Kamu yakin mau hapus klasifikasi ini?" data-rincian="Data yang sudah dihapus tidak bisa dikembalikan." data-iya="Iya, hapus" data-bahaya>@csrf @method('DELETE')<button class="tautan-hapus">Hapus</button></form>@else<span class="bantuan">{{ $k->akun->count() }} akun</span>@endif</li>@endforeach</ul>
        </div>
    </div>
</div>
@endsection
@section('skrip')
<script>
const klasifikasi = document.getElementById('id_klasifikasi'), nomorAkun = document.getElementById('no_akun');
const awal = { klasifikasi: @js((string) ($editCoa?->ID_Klasifikasi ?? '')), nomor: @js((string) ($editCoa?->No_Akun ?? '')) };
klasifikasi.addEventListener('change', () => { nomorAkun.value = klasifikasi.value && klasifikasi.value === awal.klasifikasi ? awal.nomor : (klasifikasi.selectedOptions[0].dataset.nomor || ''); });
</script>
@include('partials.custom-form-validation')
@endsection
