@php $sisa = max(0, $kegiatan->Kuota - $kegiatan->pendaftaran_count); @endphp
<article class="kartu"><div class="kartu-foto">Ranah Rengkuh @if ($kegiatan->fotoUrl())<img src="{{ $kegiatan->fotoUrl() }}" alt="Foto {{ $kegiatan->Nama_Kegiatan }}">@endif<span class="program">{{ $kegiatan->Kategori ?: 'Umum' }}</span></div>
<div class="kartu-isi"><h3>{{ $kegiatan->Nama_Kegiatan }}</h3><span>{{ $kegiatan->Tanggal_Kegiatan->format('d/m/Y') }}</span><span>{{ $kegiatan->Lokasi ?: 'Lokasi menyusul' }}</span>
<span>{{ (float) $kegiatan->Biaya > 0 ? 'Rp'.number_format((float) $kegiatan->Biaya, 0, ',', '.') : 'Gratis' }} · {{ $sisa ? 'Sisa '.$sisa.' orang' : 'Kuota penuh' }}</span>
<a class="btn {{ $sisa ? '' : 'kedua' }}" href="{{ route('volunteer.kegiatan.detail', $kegiatan->ID_Kegiatan) }}">Lihat Detail</a></div></article>
