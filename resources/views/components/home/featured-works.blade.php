@props(['works', 'workTopics'])
<section class="home-shell home-section" aria-labelledby="home-works-title">
    <x-home.heading id="home-works-title" title="Những thế giới văn chương" :url="route('catalog', 'tac-pham')" label="Tất cả tác phẩm" />
    @if ($works->isEmpty())
        <p class="empty-state">Các tác phẩm sẽ xuất hiện khi có câu văn được xuất bản.</p>
    @else
        <ul class="home-gallery home-works">
            @foreach ($works as $work)
                <li><x-home.work-card :work="$work" :topics="($workTopics[$work->id] ?? $work->topics)->take(2)" /></li>
            @endforeach
        </ul>
    @endif
</section>
