<x-filament-panels::page>
    <style>
        .vnc-metrics-stack { display:grid; grid-template-columns:minmax(0,1fr); min-width:0; gap:1.25rem; }
        .vnc-metrics-controls { display:flex; align-items:center; gap:.5rem; flex-wrap:wrap; }
        .vnc-metrics-controls h3 { font-size:.875rem; font-weight:600; margin-inline-end:.25rem; }
        .vnc-metrics-summary { display:grid; gap:1rem; grid-template-columns:repeat(auto-fit,minmax(min(100%,14rem),1fr)); }
        .vnc-metrics-value { font-size:clamp(1.75rem,3vw,2.4rem); line-height:1.15; font-weight:700; font-variant-numeric:tabular-nums; }
        .vnc-metrics-copy { opacity:.8; font-size:.875rem; margin-top:.35rem; line-height:1.55; }
        .vnc-metrics-chart { display:block; width:100%; max-width:100%; height:11rem; color:#465c4b; }
        .dark .vnc-metrics-chart { color:#a8c5ab; }
        .vnc-metrics-axis { display:flex; justify-content:space-between; gap:.5rem; margin-top:.5rem; font-size:.8rem; }
        .vnc-metrics-details { margin-top:.9rem; font-size:.875rem; }
        .vnc-metrics-details summary { cursor:pointer; width:fit-content; text-decoration:underline; text-underline-offset:.25em; }
        .vnc-metrics-list { list-style:none; padding:0; margin:0; }
        .vnc-metrics-list li { display:grid; grid-template-columns:2ch minmax(0,1fr) auto; gap:.8rem; align-items:center; padding:.65rem 0; border-bottom:1px solid currentColor; border-bottom-color:color-mix(in srgb,currentColor 15%,transparent); }
        .vnc-metrics-list li:last-child { border-bottom:0; }
        .vnc-metrics-list a { overflow-wrap:anywhere; text-decoration:underline; text-underline-offset:.25em; }
        .vnc-metrics-list strong { font-variant-numeric:tabular-nums; }
    </style>

    <div class="vnc-metrics-stack">
        <nav class="vnc-metrics-controls" aria-label="Khoảng thời gian">
            <h3>Khoảng thời gian</h3>
            @foreach ([7, 30, 90] as $period)
                <x-filament::button tag="a" :href="\App\Filament\Pages\WebsiteAnalytics::getUrl(['period' => $period, 'kind' => $kind])" :color="$days === $period ? 'primary' : 'gray'" :aria-current="$days === $period ? 'true' : null">
                    {{ $period }} ngày
                </x-filament::button>
            @endforeach
        </nav>

        <div class="vnc-metrics-summary">
            @foreach ([
                ['Lượt xem website', $views, 'Lượt mở trang thư viện và lượt xem câu văn trong Tùy Duyên.'],
                ['Lượt xem nội dung', $reads, 'Lượt mở trang câu văn và các hồ sơ văn học.'],
                ['Lượt tìm kiếm', $searches, 'Lượt mở Kho văn phong có nhập từ khóa.'],
            ] as [$label, $total, $description])
                <x-filament::section :heading="$label">
                    <p class="vnc-metrics-value">{{ number_format($total, 0, ',', '.') }}</p>
                    <p class="vnc-metrics-copy">{{ $description }}</p>
                </x-filament::section>
            @endforeach
        </div>

        <x-filament::section heading="Xu hướng theo ngày" description="Thống kê theo múi giờ của website, gồm hôm nay.">
            @if ($views)
                <svg class="vnc-metrics-chart" viewBox="0 0 {{ $days * 12 }} 100" preserveAspectRatio="none" role="img" aria-label="Biểu đồ cột lượt xem theo ngày">
                    @foreach ($series as $point)
                        @php($height = 100 * $point['total'] / $peak)
                        <rect x="{{ $loop->index * 12 + 1 }}" y="{{ 100 - $height }}" width="10" height="{{ $height }}" fill="currentColor">
                            <title>{{ $point['day'] }} · {{ $point['total'] }} lượt xem</title>
                        </rect>
                    @endforeach
                </svg>
                <div class="vnc-metrics-axis"><span>{{ $series->first()['day'] }}</span><span>{{ $series->last()['day'] }}</span></div>
                <details class="vnc-metrics-details">
                    <summary>Xem số lượt theo từng ngày</summary>
                    <ul class="vnc-metrics-list">
                        @foreach ($series as $point)
                            <li><span></span><span>{{ $point['day'] }}</span><strong>{{ number_format($point['total'], 0, ',', '.') }} lượt</strong></li>
                        @endforeach
                    </ul>
                </details>
            @else
                <p class="vnc-metrics-copy">Chưa có lượt xem trong khoảng thời gian này.</p>
            @endif
        </x-filament::section>

        <x-filament::section heading="Nội dung được xem nhiều nhất" description="Tối đa 10 nội dung đang công khai, xếp theo lượt xem trong kỳ.">
            <div class="vnc-metrics-stack">
                <nav class="vnc-metrics-controls" aria-label="Loại nội dung">
                    @foreach ($kinds as $value => $label)
                        <x-filament::button tag="a" :href="\App\Filament\Pages\WebsiteAnalytics::getUrl(['period' => $days, 'kind' => $value])" :color="$kind === $value ? 'primary' : 'gray'" :aria-current="$kind === $value ? 'true' : null">{{ $label }}</x-filament::button>
                    @endforeach
                </nav>
                <ol class="vnc-metrics-list">
                    @forelse ($ranking as $entry)
                        <li><span aria-hidden="true">{{ $loop->iteration }}</span><a href="{{ $entry['url'] }}">{{ \Illuminate\Support\Str::limit($entry['title'], 120) }}</a><strong>{{ number_format($entry['total'], 0, ',', '.') }} lượt</strong></li>
                    @empty
                        <li><span></span><p>Chưa có dữ liệu cho loại nội dung này.</p></li>
                    @endforelse
                </ol>
            </div>
        </x-filament::section>

        @if ($randomReading->isNotEmpty())
            <x-filament::section heading="Tùy Duyên" description="Chỉ ghi nhận câu văn khi đã hiển thị.">
                <ul class="vnc-metrics-list">
                    @foreach (['random_reading_opened' => 'Mở chế độ đọc', 'random_quote_viewed' => 'Xem câu văn', 'random_quote_next' => 'Đọc tiếp', 'random_quote_previous' => 'Quay lại câu trước', 'random_reading_exited' => 'Rời chế độ đọc'] as $event => $label)
                        <li><span></span><span>{{ $label }}</span><strong>{{ number_format($randomReading->get($event, 0), 0, ',', '.') }} lượt</strong></li>
                    @endforeach
                </ul>
            </x-filament::section>
        @endif
        <p class="vnc-metrics-copy">Một lần tải trang hợp lệ được tính là một lượt xem. Số liệu có thể gồm lượt đọc lại của cùng một người.</p>
    </div>
</x-filament-panels::page>
