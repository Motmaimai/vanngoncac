@props(['record', 'section', 'priority' => false])
@php
    $upload = \App\Services\Literature\Artwork::uploadedUrl($record, $section);
    $index = abs(crc32($record->slug)) % 6;
    $marks = ['山', '水', '風', '月', '林', '雲'];
    $topicArt = ['nho-gia' => 'pavilion.webp', 'dao-gia' => 'mists.webp', 'kiem-dao' => 'mountain-traveler.webp', 'tieu-dao' => 'river-mobile.webp', 'buong-bo' => 'plum.webp', 'co-doc' => 'winter-scholar.webp', 'chap-niem' => 'bamboo-walker.webp', 'doc-sach' => 'plum-reader.webp'];
    $topicImage = $section === 'chu-de' ? ($topicArt[$record->slug] ?? null) : null;
    $lotus = $section === 'chu-de' && $record->slug === 'phat-gia' && !$upload;
    $kind = ['tac-pham' => 'Bìa minh họa', 'tac-gia' => 'Dấu tên', 'nhan-vat' => 'Minh họa thư pháp', 'chu-de' => 'Minh họa'][$section];
@endphp
<span {{ $attributes->class(['universe-art', 'universe-art--'.$section, 'universe-ink-'.$index, 'universe-art--upload' => $upload, 'universe-art--lotus' => $lotus]) }}>
    @if ($upload || $topicImage)
        <img src="{{ $upload ?? asset('art/home/'.$topicImage) }}" alt="" width="{{ $section === 'chu-de' ? 640 : 480 }}" height="{{ $section === 'chu-de' ? 400 : 640 }}" @if ($priority) fetchpriority="high" @else loading="lazy" @endif decoding="async">
        @unless ($upload)<span class="universe-art-label">{{ $kind }}</span>@endunless
    @elseif ($lotus)
        <span class="universe-lotus" aria-hidden="true"><span></span></span>
        <span class="universe-art-label">{{ $kind }}</span>
    @else
        <span class="universe-art-mark" aria-hidden="true">{{ $section === 'chu-de' ? $marks[$index] : ($record->original_name ? mb_substr($record->original_name, 0, $section === 'tac-gia' ? 1 : 2) : mb_substr($record->name, 0, 1)) }}</span>
        @if ($section === 'tac-pham')<span class="universe-book-title">{{ $record->name }}</span>@endif
        <span class="universe-art-label">{{ $kind }}</span>
    @endif
</span>
