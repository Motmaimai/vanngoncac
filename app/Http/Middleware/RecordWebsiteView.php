<?php

namespace App\Http\Middleware;

use App\Services\WebsiteAnalytics;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RecordWebsiteView
{
    public function __construct(private WebsiteAnalytics $analytics) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200
            || ! str_starts_with((string) $response->headers->get('Content-Type'), 'text/html')
            || ! $this->analytics->countsRequest($request)) {
            return $response;
        }

        $slug = (string) $request->route('slug');
        $term = $request->query('q');
        $kind = match ($request->route()->getName()) {
            'home' => 'home',
            'quotes.index' => is_string($term) && trim($term) !== '' ? 'search' : 'archive',
            'quotes.show' => 'quote',
            'catalog' => $slug === '' ? 'catalog' : $request->route('section'),
        };

        $this->analytics->record($kind, $slug);

        return $response;
    }
}
