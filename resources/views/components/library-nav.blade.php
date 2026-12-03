<a href="{{ route('quotes.index') }}" @if(request()->routeIs('quotes.*')) aria-current="true" @endif>Kho văn phong</a>
@foreach (\App\Services\Library::CATALOGS as $section => [, $label])
    <a href="{{ route('catalog', $section) }}" @if(request()->route('section') === $section) aria-current="true" @endif>{{ $label }}</a>
@endforeach
