@props(['work', 'topics'])
<article class="home-work">
    <a class="home-cover universe-home-cover" href="{{ route('catalog', ['tac-pham', $work->slug]) }}" aria-label="{{ $work->name }}">
        <x-universe.art :record="$work" section="tac-pham" />
    </a>
    <div class="home-card-copy">
        <h3>{{ $work->name }}</h3>
        @if ($work->author)<p class="home-card-byline">{{ $work->author->name }}</p>@endif
        <p class="home-count">{{ $work->published_count }} câu văn</p>
        @if ($work->description)<p>{{ \Illuminate\Support\Str::limit($work->description, 110, '…', true) }}</p>@endif
        @if ($topics->isNotEmpty())
            <ul class="home-work-topics">
                @foreach ($topics as $topic)<li><a href="{{ route('catalog', ['chu-de', $topic->slug]) }}">{{ $topic->name }}</a></li>@endforeach
            </ul>
        @endif
        <a class="home-text-link" href="{{ route('catalog', ['tac-pham', $work->slug]) }}" aria-label="Khám phá {{ $work->name }}">Khám phá tác phẩm</a>
    </div>
</article>
