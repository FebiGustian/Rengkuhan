@extends('partials.mandala-layout')
@section('judul', 'Kelola Volunteer')
@section('remah', 'Kelola Volunteer')
@section('gaya')
.kotak-angka { display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:16px; margin-bottom:18px; }
.kotak-angka div { padding:18px 22px; border-radius:14px; background:#e8dffc; color:#55447a; font-size:12px; font-weight:600; }
.kotak-angka div:nth-child(2) { background:#d7ecff; }
.kotak-angka div:nth-child(3) { background:#ede8f8; }
.kotak-angka strong { display:block; margin-top:6px; color:#3b2a68; font-size:26px; }
@endsection
@section('isi')
<h1 class="page-title">Kelola Volunteer</h1>
<p class="page-subtitle">Lihat data diri dan partisipasi volunteer Ranah Rengkuh.</p>
<div class="kotak-angka">
    <div>Jumlah volunteer<strong>{{ $totalVolunteer }}</strong></div>
    <div>Volunteer aktif<strong>{{ $volunteerAktif }}</strong></div>
    <div>Volunteer nonaktif<strong>{{ $volunteerNonAktif }}</strong></div>
</div>
<div class="card">
    <form method="GET" action="{{ route('pengurus.volunteer.index') }}" class="filter-form">
        <div class="field"><label for="search">Pencarian</label><input class="input" id="search" type="search" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau email"></div>
        <div class="field"><label for="status">Status</label><select class="input" id="status" name="status"><option value="">Semua status</option><option value="aktif" @selected(request('status') === 'aktif')>Aktif</option><option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option></select></div>
        <div class="aksi-form"><button class="btn" type="submit">Terapkan Filter</button><a class="btn btn-kedua" href="{{ route('pengurus.volunteer.index') }}">Reset</a></div>
    </form>
</div>
<div class="card">
    <div class="table-wrap"><table class="data">
        <thead><tr><th>Nama Volunteer</th><th>Email</th><th>Nomor Telepon</th><th>Kegiatan Diikuti</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($volunteerList as $vol)
            <tr><td><strong>{{ $vol->Nama }}</strong></td><td>{{ $vol->Email }}</td><td>{{ $vol->No_Telpon ?: '-' }}</td><td>{{ $vol->pendaftaran_count }} kegiatan</td>
                <td><span class="label {{ $vol->pendaftaran_count > 0 ? 'label-hijau' : 'label-abu' }}">{{ $vol->pendaftaran_count > 0 ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td><a class="btn btn-kedua btn-kecil" href="{{ route('pengurus.volunteer.show', $vol->ID_Volunteer) }}">Detail</a></td></tr>
        @empty<tr><td colspan="6" class="kosong">Tidak ada volunteer yang cocok dengan filter ini.</td></tr>@endforelse
        </tbody>
    </table></div>
    {{ $volunteerList->links() }}
    <p class="bantuan">Volunteer berstatus aktif jika pernah mendaftar minimal satu kegiatan.</p>
</div>
@endsection
