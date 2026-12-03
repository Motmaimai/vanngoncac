@props(['card'])
@php
    $quote = $card['quote'];
    $url = route('quotes.show', $quote->slug);
    $image = $card['artwork'] ?? $card['portrait'] ?? ($card['variant'] === 'featured' ? $card['cover'] : null);
@endphp
<article class="literary-card literary-card-{{ $card['variant'] }}">
    @if ($image)
        <img class="literary-card-art" src="{{ $image }}" alt="{{ $card['artwork'] ? $card['alt'] : '' }}" width="480" height="360" loading="lazy" decoding="async">
    @endif
    <div class="literary-card-body">
        <blockquote>{{ \Illuminate\Support\Str::limit($quote->content, 240, '…', true) }}</blockquote>
        <p class="literary-byline">{{ $quote->attribution() ?: 'Chưa rõ nguồn' }}</p>
        @if (isset(\App\Models\Quote::TYPES[$quote->literary_type]))
            <p class="literary-byline">{{ \App\Models\Quote::TYPES[$quote->literary_type] }}</p>
        @endif
        @if ($quote->verification_status === \App\Models\Quote::DEMO_STATUS && $quote->character)
            <p class="literary-byline">Nhân vật tham chiếu: {{ $quote->character->name }}</p>
        @endif
        @if ($quote->relationLoaded('topics'))
            <div class="literary-tags">
                @foreach ($quote->topics->take(2) as $topic)<a href="{{ route('quotes.index', ['topics' => $topic->slug]) }}">{{ $topic->name }}</a>@endforeach
            </div>
        @endif
        <div class="literary-card-footer">
            <x-home.source-status :quote="$quote" />
            <a class="home-text-link" href="{{ $url }}">Đọc toàn văn</a>
        </div>
        @if ($card['variant'] === 'character')
            <div class="quote-actions" data-quote-actions data-url="{{ $url }}" hidden>
                <template data-quote-text>{{ $quote->content }}</template>
                <button class="home-text-link" type="button" data-copy>Sao chép</button>
                <button class="home-text-link" type="button" data-share>Chia sẻ</button>
                <p role="status"></p>
            </div>
        @endif
    </div>
</article>
