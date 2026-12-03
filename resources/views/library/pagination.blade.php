@if ($paginator->hasPages())
    <nav aria-label="Phân trang" class="flex flex-wrap items-center gap-2">
        @if ($paginator->previousPageUrl())<a class="vnc-button vnc-button-secondary" href="{{ $paginator->previousPageUrl() }}" rel="prev">Trang trước</a>@endif
        <span class="px-3">Trang {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->nextPageUrl())<a class="vnc-button vnc-button-secondary" href="{{ $paginator->nextPageUrl() }}" rel="next">Trang sau</a>@endif
    </nav>
@endif
