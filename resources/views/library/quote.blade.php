@php
    $crumbs = [['Trang chủ', route('home')], ['Kho văn phong', route('quotes.index')]];
    if (!$preview && $quote->work && $quote->work->catalog_status !== 'draft') $crumbs[] = [$quote->work->name, route('catalog', ['tac-pham', $quote->work->slug])];
    elseif (!$preview && ($topic = $quote->topics->first())) $crumbs[] = [$topic->name, route('quotes.index', ['topics' => $topic->slug])];
    $crumbs[] = ['Văn phong', null];
    $schema = $preview ? null : [
        '@context' => 'https://schema.org',
        '@graph' => [
            ['@type' => 'CreativeWork', 'url' => $canonical, 'text' => $quote->content, 'inLanguage' => 'vi'],
            ['@type' => 'BreadcrumbList', 'itemListElement' => collect($crumbs)->map(fn ($item, $index) => [
                '@type' => 'ListItem', 'position' => $index + 1, 'name' => $item[0], 'item' => $item[1] ?? $canonical,
            ])->all()],
        ],
    ];
    $image = $art['artwork'] ?? $art['portrait'];
@endphp
<x-layout editorial :$title :$description :$canonical :$noindex :$schema :social-image="$preview ? null : $image">
    <div class="home-shell literary-detail">
        <x-quotes.breadcrumb :items="$crumbs" />
        @if ($preview)<p class="literary-kicker">Bản xem trước dành cho quản trị viên</p>@endif
        <article>
            <header @class(['literary-hero', 'literary-hero-illustrated' => $image])>
                @if ($image)
                    <img src="{{ $image }}" alt="{{ $art['artwork'] ? $art['alt'] : '' }}" width="840" height="630" fetchpriority="high">
                @endif
                <div>
                    <h1 class="sr-only">{{ $title }}</h1>
                    <figure>
                        <blockquote class="literary-hero-text" id="quote-content">{{ $quote->content }}</blockquote>
                        <figcaption>
                            {{ $quote->attribution() ?: 'Chưa rõ nguồn' }}
                            @if ($quote->verification_status === \App\Models\Quote::DEMO_STATUS && $quote->character)
                                <br>Nhân vật tham chiếu: {{ $quote->character->name }}
                            @endif
                        </figcaption>
                    </figure>
                    <x-home.source-status :quote="$quote" />
                </div>
            </header>
            @unless ($preview)
                <div class="literary-action-bar">
                    <div class="quote-actions" data-quote-actions data-url="{{ $canonical }}" hidden>
                        <button class="literary-control" type="button" data-copy>Sao chép câu văn</button>
                        <button class="literary-control" type="button" data-share>Chia sẻ</button>
                        <p role="status"></p>
                    </div>
                    <button class="literary-control" type="button" data-reader-open hidden>Thưởng văn</button>
                    <a class="home-text-link" href="{{ route('quotes.random') }}">Khám phá ngẫu nhiên</a>
                </div>
                <x-quotes.reader :$quote />
            @endunless
            <div class="literary-reading-layout">
                <div>
                    @if (filled($quote->commentary))
                        <section class="literary-interpretation" aria-labelledby="commentary-title">
                            <h2 id="commentary-title">Luận bàn &amp; cảm ngộ</h2>
                            @foreach (preg_split('/\R\s*\R/u', trim($quote->commentary)) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
                        </section>
                    @endif
                    <x-quotes.citation :$quote :$preview />
                    @if ($quote->topics->isNotEmpty())
                        <section class="literary-detail-topics" aria-labelledby="detail-topics-title">
                            <h2 id="detail-topics-title">Chủ đề</h2>
                            <div class="literary-tags">@foreach ($quote->topics as $topic)<a href="{{ route('quotes.index', ['topics' => $topic->slug]) }}">{{ $topic->name }}</a>@endforeach</div>
                        </section>
                    @endif
                    @foreach ($quote->images as $illustration)
                        @if (\Illuminate\Support\Facades\Storage::disk('local')->exists($illustration->path))
                            <figure class="literary-illustration">
                                <img src="{{ route('quotes.image', $illustration) }}" alt="{{ $illustration->alt }}" width="840" height="630" loading="lazy">
                                <figcaption>{{ $illustration->rights }}</figcaption>
                            </figure>
                        @endif
                    @endforeach
                </div>
                <x-quotes.context :$quote :$counts />
            </div>
        </article>
        @unless ($preview)
            @if ($relatedGroups->isNotEmpty())
                <section class="literary-related" aria-labelledby="related-title">
                    <x-home.heading id="related-title" title="Những lời văn đồng điệu" />
                    <div class="literary-related-groups">
                        @foreach ($relatedGroups as $label => $items)
                            <div>
                                <h3>{{ $label }}</h3>
                                <div class="archive-cards">@foreach ($items as $item)<x-quotes.card :card="$item" />@endforeach</div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
            <x-quotes.reading-navigation :$neighbors />
        @endunless
    </div>
</x-layout>
