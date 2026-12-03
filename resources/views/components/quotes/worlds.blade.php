@props(['worlds', 'filters'])
@if ($worlds->isNotEmpty())
<nav aria-label="Khám phá theo tác phẩm" class="archive-worlds" data-worlds>
    <button type="button" class="archive-world-arrow" data-world-direction="-1" aria-label="Tác phẩm phía trước" aria-controls="archive-world-track" hidden>
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="m15 6-6 6 6 6" /></svg>
    </button>
    <div id="archive-world-track" class="archive-world-track" data-world-track>
    @php($base = \Illuminate\Support\Arr::except($filters, ['work', 'character']))
    <a href="{{ route('quotes.index', $base) }}" @if(!isset($filters['work'])) aria-current="true" @endif>Tất cả</a>
    @foreach ($worlds as $work)
        <a href="{{ route('quotes.index', ['work' => $work->slug] + $base) }}" @if(($filters['work'] ?? '') === $work->slug) aria-current="true" @endif>
            <img src="{{ $work->cover_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($work->cover_path) ? route('catalog.cover', $work->slug) : asset('art/home/'.['pavilion.webp','mists.webp','plum.webp','pines.webp'][$loop->index % 4]) }}" alt="" width="32" height="44" loading="lazy">
            {{ $work->name }}
        </a>
    @endforeach
    </div>
    <button type="button" class="archive-world-arrow" data-world-direction="1" aria-label="Tác phẩm phía sau" aria-controls="archive-world-track" hidden>
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
    </button>
</nav>
@endif
