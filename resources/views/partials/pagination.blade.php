@if ($paginator->hasPages())
<nav class="pagination">
    @if ($paginator->onFirstPage())<span class="disabled">‹</span>@else<a href="{{ $paginator->previousPageUrl() }}">‹</a>@endif
    <span>Halaman {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">›</a>@else<span class="disabled">›</span>@endif
</nav>
@endif
