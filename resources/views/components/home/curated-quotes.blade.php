@props(['quotes'])
<section class="home-shell home-section" aria-labelledby="home-curated-title">
    <x-home.heading id="home-curated-title" title="Văn phong chọn lọc" :url="route('quotes.index')" label="Mở kho văn phong" />
    @if ($quotes->isEmpty())
        <p class="empty-state">Thư các chưa có thêm câu văn để giới thiệu.</p>
    @else
        <div class="home-curated">
            @foreach ($quotes as $quote)
                <x-home.editorial-quote :quote="$quote" :variant="['editorial', 'ink', 'compact', 'character', 'featured', 'poster'][$loop->index]" />
            @endforeach
        </div>
    @endif
</section>
