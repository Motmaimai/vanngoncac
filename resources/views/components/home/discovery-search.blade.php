@props(['topics'])
<section class="home-discovery home-shell" aria-labelledby="home-search-title">
    <div>
        <h2 id="home-search-title">Tìm trong thư các</h2>
        <p>Câu văn, tác phẩm, nhân vật, tác giả và chủ đề.</p>
    </div>
    <div class="home-discovery-body">
        <x-search-form id="home-search" />
        @if ($topics->isNotEmpty())
            <div class="home-suggestions" aria-label="Gợi ý khám phá">
                @foreach ($topics->take(4) as $topic)
                    <a href="{{ route('catalog', ['chu-de', $topic->slug]) }}">{{ $topic->name }}</a>
                @endforeach
            </div>
        @endif
    </div>
</section>
