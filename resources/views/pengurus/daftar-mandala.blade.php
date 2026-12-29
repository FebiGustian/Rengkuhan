@extends('partials.mandala-layout')
@section('judul', 'Data Mandala')
@section('remah', 'Data Mandala')
@section('gaya')
.sakelar { display:inline-flex; align-items:center; gap:9px; padding:0; border:0; background:none; color:#6b5f86; font:inherit; font-size:12px; font-weight:700; cursor:pointer; }
.sakelar i { position:relative; width:40px; height:22px; border-radius:20px; background:#cbc4da; transition:background .15s; }
.sakelar i::after { content:''; position:absolute; top:3px; left:3px; width:16px; height:16px; border-radius:50%; background:#fff; transition:transform .15s; }
.sakelar.nyala { color:#1f6e41; }
.sakelar.nyala i { background:#2f9c5d; }
.sakelar.nyala i::after { transform:translateX(18px); }
.sakelar:disabled { cursor:not-allowed; opacity:.6; }
@endsection
@section('isi')
<h1 class="page-title">Data Mandala Terdaftar</h1>
<p class="page-subtitle">Klik status untuk mengaktifkan atau menonaktifkan akun. Mandala nonaktif tidak dapat masuk.</p>
<div class="card"><div class="table-wrap"><table class="data">
    <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Jabatan</th><th>Nomor Telepon</th><th>Status</th></tr></thead>
    <tbody>
    @foreach ($mandalaList as $item)
        @php $sayaSendiri = $item->ID_Mandala === $mandala->ID_Mandala; @endphp
        <tr><td>{{ $loop->iteration }}</td>
            <td><strong>{{ $item->Nama }}</strong> @if ($sayaSendiri)<span class="label label-abu">Anda</span>@endif</td>
            <td>{{ $item->Email }}</td><td>{{ $item->Jabatan ?: '-' }}</td><td>{{ $item->No_Telpon ?: '-' }}</td>
            <td>
            @if ($item->Status_Verifikasi !== \App\Models\Mandala::STATUS_APPROVED)
                <span class="label {{ $item->Status_Verifikasi === \App\Models\Mandala::STATUS_PENDING ? 'label-kuning' : 'label-merah' }}">{{ $item->Status_Verifikasi === \App\Models\Mandala::STATUS_PENDING ? 'Menunggu verifikasi' : 'Ditolak' }}</span>
            @else
                <form method="POST" action="{{ route('pengurus.mandala.status', $item->ID_Mandala) }}" data-konfirmasi="{{ $item->Status_Aktif ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $item->Nama }}?" data-rincian="{{ $item->Status_Aktif ? 'Akun ini tidak bisa masuk sampai diaktifkan lagi.' : 'Akun ini bisa masuk lagi sebagai Mandala.' }}" data-iya="{{ $item->Status_Aktif ? 'Iya, nonaktifkan' : 'Iya, aktifkan' }}" @if ($item->Status_Aktif) data-bahaya @endif>@csrf @method('PATCH')
                    <button type="submit" class="sakelar {{ $item->Status_Aktif ? 'nyala' : '' }}" role="switch" aria-checked="{{ $item->Status_Aktif ? 'true' : 'false' }}" @disabled($sayaSendiri) @if ($sayaSendiri) title="Akunmu sendiri tidak dapat dinonaktifkan" @endif><i></i>{{ $item->Status_Aktif ? 'Aktif' : 'Nonaktif' }}</button>
                </form>
            @endif
            </td></tr>
    @endforeach
    </tbody>
</table></div></div>
@endsection
