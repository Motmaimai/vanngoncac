@props(['settings'])
<footer class="home-footer">
    <div class="home-shell home-footer-grid">
        <div class="home-footer-brand">
            <a href="{{ route('home') }}" class="brand"><span class="brand-mark" aria-hidden="true">文</span>{{ $settings->brand }}</a>
            <p class="home-footer-slogan">{{ $settings->slogan }}</p>
        </div>
        <nav class="home-footer-links" aria-label="Khám phá thư viện"><x-library-nav /></nav>
        <div class="home-footer-meta">
            <small>© {{ now()->year }} {{ $settings->brand }}</small>
            <nav aria-label="Chính sách thư viện">
                <a href="{{ route('library.policies') }}#nguon">Nguồn trích dẫn</a>
                <a href="{{ route('library.policies') }}#ban-quyen">Bản quyền</a>
            </nav>
        </div>
    </div>
</footer>
