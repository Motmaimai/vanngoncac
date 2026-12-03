@props(['quote'])
<dialog class="literary-dialog reader-dialog" data-reader-dialog aria-labelledby="reader-title">
    <div class="reader-shell">
        <header class="reader-toolbar">
            <h2 id="reader-title">Thưởng văn</h2>
            <div>
                <label for="reader-paper">Nền đọc</label>
                <select id="reader-paper" data-reader-paper>
                    <option value="ivory">Giấy tuyên</option><option value="aged">Giấy cổ</option><option value="night">Đêm tĩnh</option>
                </select>
                <button class="literary-control" type="button" data-reader-step="-1" aria-label="Giảm cỡ chữ">A−</button>
                <button class="literary-control" type="button" data-reader-step="1" aria-label="Tăng cỡ chữ">A+</button>
                <button class="literary-control" type="button" data-reader-close>Thoát</button>
            </div>
        </header>
        <div class="reader-copy">
            <blockquote>{{ $quote->content }}</blockquote>
            <p>{{ $quote->attribution() ?: 'Chưa rõ nguồn' }}</p>
            <x-home.source-status :quote="$quote" />
            @if ($quote->chapter_reference)<p>{{ $quote->chapter_reference }}</p>@endif
            @if (in_array(parse_url($quote->source_url ?? '', PHP_URL_SCHEME), ['http','https'], true))
                <p><a href="{{ $quote->source_url }}" class="home-text-link">Liên kết nguồn</a></p>
            @endif
            @if ($quote->verification_note)<p>{{ $quote->verification_note }}</p>@endif
        </div>
    </div>
</dialog>
