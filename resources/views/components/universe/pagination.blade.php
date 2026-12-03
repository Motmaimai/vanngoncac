@props(['paginator'])
@if ($paginator->hasPages())
    <nav class="universe-pagination" aria-label="Phân trang">
        @if ($paginator->previousPageUrl())<a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Trang trước">←</a>@endif
        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $number => $url)
            @if ($number === $paginator->currentPage())<span aria-current="page">{{ $number }}</span>@else<a href="{{ $url }}" aria-label="Trang {{ $number }}">{{ $number }}</a>@endif
        @endforeach
        @if ($paginator->nextPageUrl())<a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Trang sau">→</a>@endif
    </nav>
@endif
