@props(['neighbors'])
<nav class="literary-reading-nav" aria-label="Đọc tiếp">
    @foreach (['before' => 'Văn phong trước', 'after' => 'Văn phong tiếp theo'] as $key => $label)
        @if ($item = $neighbors[$key])
            <a href="{{ route('quotes.show', $item->slug) }}">
                <span>{{ $label }}</span><strong>{{ \Illuminate\Support\Str::limit($item->content, 75, '…', true) }}</strong>
            </a>
        @endif
    @endforeach
    <a href="{{ route('quotes.random') }}">Gặp một câu văn ngẫu nhiên</a>
    <a href="{{ route('quotes.index') }}">Quay về kho văn phong</a>
</nav>
