@if ($paginator->total() > 0)
<nav class="paginasi" aria-label="Halaman data">
    <span class="paginasi-info">Menampilkan {{ $paginator->firstItem() ?? 0 }} sampai {{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} data</span>
    <div class="paginasi-tombol">
        @if ($paginator->onFirstPage())<span class="mati">Sebelumnya</span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>@endif
        @foreach ($elements as $element)
            @if (is_string($element))<span class="mati">{{ $element }}</span>@endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())<span class="aktif" aria-current="page">{{ $page }}</span>@else<a href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>@endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>@else<span class="mati">Berikutnya</span>@endif
    </div>
</nav>
<style>
.paginasi { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-top:18px; }
.paginasi-info { color:#857b9e; font-size:12px; }
.paginasi-tombol { display:flex; flex-wrap:wrap; gap:6px; }
.paginasi-tombol > * { display:inline-flex; min-width:36px; height:36px; align-items:center; justify-content:center; padding:0 11px; border:1px solid #dcd3ee; border-radius:9px; background:#fff; color:#5d4692; font-size:13px; font-weight:700; text-decoration:none; }
.paginasi-tombol a:hover { background:#f1edfa; }
.paginasi-tombol .aktif { border-color:#5d4692; background:#5d4692; color:#fff; }
.paginasi-tombol .mati { background:#f8f6fd; color:#b0a7c6; }
</style>
@endif
