@if ($kegiatan->fotoUrl())<img class="foto-panel" src="{{ $kegiatan->fotoUrl() }}" alt="Foto {{ $kegiatan->Nama_Kegiatan }}">@else<div class="foto-panel foto-kosong">Belum ada foto</div>@endif
