@if ($paginator->hasPages())
<nav class="pager" role="navigation" aria-label="Halaman">
    @if ($paginator->onFirstPage())<span>← Sebelumnya</span>@else<a href="{{ $paginator->previousPageUrl() }}">← Sebelumnya</a>@endif
    <span style="opacity:1">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">Berikutnya →</a>@else<span>Berikutnya →</span>@endif
</nav>
@endif
