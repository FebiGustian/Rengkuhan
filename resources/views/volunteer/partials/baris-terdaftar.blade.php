@php $status = $p->statusVolunteer(); @endphp
<div class="baris-kegiatan"><div><strong>{{ $p->kegiatan->Nama_Kegiatan }}</strong><small>{{ $p->kegiatan->Tanggal_Kegiatan->format('d/m/Y') }} · {{ $p->kegiatan->Lokasi ?: 'Lokasi menyusul' }}</small>@if ($p->tagihanKedaluwarsa())<small class="catatan-lewat">Kedaluwarsa karena sudah lewat tanggal kegiatan.</small>@endif</div>
<span class="label {{ $status['warna'] }}">{{ $status['teks'] }}</span>
@if ($p->bisaDibayar())<a class="btn" href="{{ route('volunteer.pembayaran.instruksi', $p->pembayaranTerakhir()->ID_Pembayaran) }}">Bayar</a>@elseif ($p->tagihanKedaluwarsa())<button class="btn" type="button" disabled title="Kegiatan sudah lewat, jadi tagihan ini tidak bisa dibayar lagi.">Bayar</button>@endif
<a class="btn kedua" href="{{ route('volunteer.kegiatan.detail', $p->ID_Kegiatan) }}">Detail</a></div>
