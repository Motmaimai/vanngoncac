@props(['items'])
<nav class="literary-crumb" aria-label="Đường dẫn">
    <ol>@foreach ($items as [$label, $url])
        <li>@if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif</li>
    @endforeach</ol>
</nav>
