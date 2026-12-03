@props(['quote', 'variant'])
<article class="home-editorial-quote home-quote-{{ $variant }}">
    @if ($variant === 'poster')<img src="{{ asset('art/home/plum-reader.webp') }}" alt="" width="840" height="630" loading="lazy" decoding="async">@endif
    <figure>
        <blockquote>{{ \Illuminate\Support\Str::limit($quote->content, $variant === 'editorial' ? 300 : 165, '…', true) }}</blockquote>
        <figcaption>{{ $quote->attribution() ?: 'Chưa rõ nguồn' }}</figcaption>
    </figure>
    <div class="home-quote-meta">
        <x-home.source-status :quote="$quote" />
        <a class="home-text-link" href="{{ route('quotes.show', $quote->slug) }}">Đọc toàn văn</a>
    </div>
</article>
