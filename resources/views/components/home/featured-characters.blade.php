@props(['characters'])
<section class="home-character-band">
    <div class="home-shell home-section" aria-labelledby="home-characters-title">
        <x-home.heading id="home-characters-title" title="Nhân vật từng nói" :url="route('catalog', 'nhan-vat')" label="Tất cả nhân vật" />
        @if ($characters->isEmpty())
            <p class="empty-state">Chưa có nhân vật trong các câu văn đã xuất bản.</p>
        @else
            <ul class="home-gallery home-characters">
                @foreach ($characters as $character)
                    <li>
                        <article class="home-character">
                            <a class="home-character-image universe-home-portrait" href="{{ route('catalog', ['nhan-vat', $character->slug]) }}" aria-label="{{ $character->name }}">
                                <x-universe.art :record="$character" section="nhan-vat" />
                            </a>
                            <div class="home-card-copy">
                                <h3>{{ $character->name }}</h3>
                                @if ($character->work)<p class="home-card-byline">{{ $character->work->name }}</p>@endif
                                <p class="home-count">{{ $character->published_count }} câu văn liên quan</p>
                                @if ($character->description)<p>{{ \Illuminate\Support\Str::limit($character->description, 108, '…', true) }}</p>@endif
                            </div>
                        </article>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
