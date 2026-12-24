@php $bayar = $p->pembayaran->sortByDesc('ID_Pembayaran')->first(); $perluBayar = $bayar?->perluDibayar(); $lewat = $p->kegiatan->sudahLewat(); @endphp
<div class="baris-kegiatan"><div><strong>{{ $p->kegiatan->Nama_Kegiatan }}</strong><small>{{ $p->kegiatan->Tanggal_Kegiatan->format('d/m/Y') }} · {{ $p->kegiatan->Lokasi ?: 'Lokasi menyusul' }}</small></div>
<span class="label {{ $perluBayar ? 'kuning' : ($lewat ? 'abu' : '') }}">{{ $perluBayar ? 'Menunggu pembayaran' : ($lewat ? 'Selesai' : 'Terdaftar') }}</span>
@if ($perluBayar && ! $lewat)<a class="btn" href="{{ route('volunteer.pembayaran.instruksi', $bayar->ID_Pembayaran) }}">Bayar</a>@endif
<a class="btn kedua" href="{{ route('volunteer.kegiatan.detail', $p->ID_Kegiatan) }}">Detail</a></div>
