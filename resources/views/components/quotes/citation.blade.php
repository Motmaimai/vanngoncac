@props(['quote', 'preview' => false])
@php
    $demo = $quote->verification_status === \App\Models\Quote::DEMO_STATUS;
    $editorial = $quote->isEditorialReflection();
    $source = in_array(parse_url($quote->source_url ?? '', PHP_URL_SCHEME), ['http','https'], true) ? $quote->source_url : null;
@endphp
<section class="literary-citation" aria-labelledby="source-title">
    <div class="literary-section-head"><h2 id="source-title">{{ $demo ? 'Thông tin câu mẫu' : ($editorial ? 'Thông tin biên tập' : 'Nguồn trích dẫn') }}</h2><x-home.source-status :quote="$quote" /></div>
    @if ($demo)<p class="literary-byline">Tác phẩm, tác giả và nhân vật tham chiếu</p>@endif
    <dl>
        @foreach (['tac-pham' => ['Tác phẩm', $quote->work], 'tac-gia' => ['Tác giả', $quote->author], 'nhan-vat' => ['Nhân vật', $quote->character]] as $section => [$label, $record])
            @if ($record)<div><dt>{{ $label }}</dt><dd>@if ($preview || $record->catalog_status === 'draft'){{ $record->name }}@else<a href="{{ route('catalog', [$section, $record->slug]) }}">{{ $record->name }}</a>@endif</dd></div>@endif
        @endforeach
        @if ($quote->chapter_reference)<div><dt>Tài liệu hoặc vị trí trích dẫn</dt><dd>{{ $quote->chapter_reference }}</dd></div>@endif
        @if ($source || !$editorial)<div><dt>Liên kết nguồn</dt><dd>@if ($source)<a href="{{ $source }}" rel="noopener noreferrer">{{ $source }}</a>@else Chưa có liên kết nguồn. @endif</dd></div>@endif
        @if ($quote->verification_note)<div><dt>{{ $editorial ? 'Ghi chú biên tập' : 'Ghi chú đối chiếu' }}</dt><dd>{{ $quote->verification_note }}</dd></div>@endif
    </dl>
</section>
