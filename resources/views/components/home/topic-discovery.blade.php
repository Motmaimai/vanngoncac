@props(['topics', 'philosophies'])
<section class="home-shell home-section" aria-labelledby="home-topic-title">
    <x-home.heading id="home-topic-title" title="Dạo giữa nhân gian" :url="route('catalog', 'chu-de')" label="Tất cả chủ đề" />
    @if ($topics->isEmpty())
        <p class="empty-state">Chủ đề sẽ xuất hiện cùng các câu văn đã xuất bản.</p>
    @else
        <ul class="home-topics">
            @foreach ($topics as $topic)
                <li>
                    <a href="{{ route('catalog', ['chu-de', $topic->slug]) }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            @switch($topic->slug)
                                @case('kiem-dao')<path d="m14 17-7-7m2 5L4 20m2-2 2 2m3-7 7-9h3v3l-9 7"/>@break
                                @case('nhan-sinh')<path d="M3 19c4-5 7-5 9-1 2-4 5-4 9 1M5 15V7c3 0 5 1 7 3 2-2 4-3 7-3v8"/>@break
                                @case('lua-chon-va-he-qua')<path d="M12 21v-8m0 0 6-6m-6 6L6 7m-3 0h3V4m12 0v3h3"/>@break
                                @default<path d="m4 19 7-14 4 8 2-4 4 10H4Z"/>
                            @endswitch
                        </svg>
                        <span>
                            <strong>{{ $topic->name }}</strong>
                            @if ($topic->description)<span>{{ \Illuminate\Support\Str::limit($topic->description, 90, '…', true) }}</span>@endif
                            <span class="home-count">{{ $topic->published_count }} câu văn</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</section>
@if ($philosophies->isNotEmpty())
    <section class="home-shell home-section" aria-labelledby="home-philosophy-title">
        <x-home.heading id="home-philosophy-title" title="Tam giáo – Ba dòng tư tưởng" />
        <div class="home-philosophies">
            @foreach ($philosophies as $item)
                <article>
                    <img src="{{ asset('art/home/'.$item['art']) }}" alt="" width="320" height="480" loading="lazy" decoding="async">
                    <div>
                        <h3><a class="home-text-link" href="{{ route('catalog', ['chu-de', $item['topic']->slug]) }}">{{ $item['label'] }}</a></h3>
                        @if ($item['topic']->description)<p>{{ $item['topic']->description }}</p>@endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
