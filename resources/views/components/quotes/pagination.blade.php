@props(['items'])
@if ($items->hasPages())
<nav class="archive-pages" aria-label="Phân trang">
    @if ($items->previousPageUrl())<a rel="prev" href="{{ $items->previousPageUrl() }}">Trang trước</a>@endif
    @foreach (array_unique([1, ...range(max(1,$items->currentPage()-1), min($items->lastPage(),$items->currentPage()+1)), $items->lastPage()]) as $page)
        @if (isset($previousPage) && $page - $previousPage > 1)<span aria-hidden="true">…</span>@endif
        @if ($page === $items->currentPage())<span aria-current="page">{{ $page }}</span>@else<a href="{{ $items->url($page) }}" aria-label="Trang {{ $page }}">{{ $page }}</a>@endif
        @php($previousPage = $page)
    @endforeach
    @if ($items->nextPageUrl())<a rel="next" href="{{ $items->nextPageUrl() }}">Trang sau</a>@endif
    <span class="archive-page-total">{{ $items->total() }} kết quả · Trang {{ $items->currentPage() }} / {{ $items->lastPage() }}</span>
</nav>
@endif
