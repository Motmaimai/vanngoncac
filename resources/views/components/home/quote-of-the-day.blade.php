@props(['quote'])
<section class="home-shell home-section" aria-labelledby="home-daily-title">
    <x-home.heading id="home-daily-title" title="Một lời cho ngày hôm nay" />
    <div class="home-daily">
        <img src="{{ asset('art/home/plum-reader.webp') }}" alt="" width="840" height="630" loading="lazy" decoding="async">
        <div class="home-daily-copy">
            <time datetime="{{ now()->toDateString() }}">{{ now()->format('d.m.Y') }}</time>
            @if ($quote)
                <figure>
                    <blockquote id="quote-content">{{ $quote->content }}</blockquote>
                    <figcaption>
                        {{ $quote->attribution() ?: 'Chưa rõ nguồn' }}
                        @if ($quote->verification_status === \App\Models\Quote::DEMO_STATUS && $quote->character)
                            <br>Nhân vật tham chiếu: {{ $quote->character->name }}
                        @endif
                    </figcaption>
                </figure>
                <x-home.source-status :quote="$quote" />
                <div class="home-daily-actions">
                    <a class="home-text-link" href="{{ route('quotes.show', $quote->slug) }}">Đọc chi tiết</a>
                    <div class="quote-actions" data-quote-actions data-url="{{ route('quotes.show', $quote->slug) }}" hidden>
                        <button class="home-text-link" type="button" data-copy>Sao chép câu văn</button>
                        <button class="home-text-link" type="button" data-share>Chia sẻ</button>
                        <p class="text-muted" role="status"></p>
                    </div>
                </div>
            @else
                <p>Thư các đang chờ câu văn đầu tiên được xuất bản.</p>
            @endif
        </div>
    </div>
</section>
