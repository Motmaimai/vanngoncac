<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuoteSearch;
use App\Models\Quote;
use App\Models\QuoteImage;
use App\Services\Homepage;
use App\Services\Library;
use App\Services\Literature\Artwork;
use App\Services\Literature\Universe;
use App\Services\QuoteDiscovery;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function __construct(private Library $library, private QuoteDiscovery $discovery) {}

    public function home(Homepage $homepage)
    {
        return view('library.home', $homepage->sections());
    }

    public function cover(string $slug)
    {
        $path = $this->library->catalog('tac-pham')->where('slug', $slug)->value('cover_path');
        abort_unless($path, 404);

        return $this->privateImage($path);
    }

    public function heroArtwork(string $size)
    {
        $settings = app('library.settings');
        $path = $size === 'mobile' ? $settings->hero_mobile_path : $settings->hero_path;
        abort_unless($path, 404);

        return $this->privateImage($path);
    }

    public function catalogMedia(string $section, string $slug, string $slot)
    {
        $field = $slot === 'banner' ? 'banner_path' : Artwork::FIELDS[$section];
        $path = $this->library->catalog($section)->where('slug', $slug)->value($field);
        abort_unless($path, 404);

        return $this->privateImage($path);
    }

    public function index(QuoteSearch $request)
    {
        $filters = array_filter($request->validated(), fn ($value) => $value !== null && $value !== '');
        if (($filters['sort'] ?? null) === 'latest') {
            unset($filters['sort']);
        }
        $filtered = $filters !== [];

        return view('library.index', $this->discovery->archive($filters) + [
            'noindex' => $filtered,
            'canonical' => $filtered ? route('quotes.index') : $request->url().($request->integer('page', 1) > 1 ? '?page='.$request->integer('page') : ''),
        ]);
    }

    public function show(string $slug)
    {
        return $this->detail($this->library->quotes()->where('slug', $slug)->firstOrFail());
    }

    public function preview(Quote $quote)
    {
        Gate::authorize('view', $quote);

        return $this->detail($quote, true);
    }

    public function image(QuoteImage $image)
    {
        $public = $image->quote()->published()->exists();
        abort_unless($public || Gate::allows('view', $image), 404);

        return $this->privateImage($image->path);
    }

    public function portrait(string $section, string $slug)
    {
        $path = $this->library->catalog($section)->where('slug', $slug)->value('portrait_path');
        abort_unless($path, 404);

        return $this->privateImage($path);
    }

    private function privateImage(string $path)
    {
        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, headers: [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function detail(Quote $quote, bool $preview = false)
    {
        return view('library.quote', $this->discovery->context($quote, $preview) + [
            'quote' => $quote, 'preview' => $preview,
            'title' => Str::limit($quote->content, 75),
            'description' => Str::limit($quote->content, 160),
            'noindex' => $preview,
            'canonical' => route('quotes.show', $quote->slug),
        ]);
    }

    public function catalog(Request $request, Universe $universe, string $section, ?string $slug = null)
    {
        [, $label, $relation] = Library::CATALOGS[$section];
        $entry = $slug === null ? null : $universe->profiles($section)->where('slug', $slug)->firstOrFail();
        $page = Universe::PAGES[$section];
        $data = $entry ? [
            'items' => $this->library->search([$relation => $slug])->paginate(12),
            'related' => $universe->related($section, $entry),
            'archiveUrl' => route('quotes.index', [$relation => $slug]),
        ] : $universe->listing($section, $request);
        $breadcrumbs = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $label, 'item' => route('catalog', $section)],
        ];
        if ($entry) {
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $entry->name, 'item' => $request->url()];
        }
        $banner = $entry ? Artwork::url($entry, $section, 'banner') : null;

        return view('library.catalog', $data + [
            'seoTitle' => $entry?->meta_title ?? $entry?->name ?? $label,
            'description' => $entry?->meta_description ?? ($entry?->description ? Str::limit($entry->description, 160) : $page[2]),
            'banner' => $banner ?? asset('art/home/'.$page[3]),
            'schema' => ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $breadcrumbs],
            'page' => $page,
            'section' => $section, 'label' => $label, 'entry' => $entry,
        ]);
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nSitemap: ".route('sitemap')."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap()
    {
        return response()->stream(function () {
            $write = function (string $url) {
                echo '<url><loc>'.htmlspecialchars($url, ENT_XML1, 'UTF-8').'</loc></url>';
            };
            echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            $write(route('home'));
            $write(route('quotes.index'));
            foreach (Library::CATALOGS as $section => $_) {
                $write(route('catalog', $section));
                foreach ($this->library->catalog($section)->reorder()->lazyById() as $item) {
                    $write(route('catalog', [$section, $item->slug]));
                }
            }
            foreach (Quote::published()->lazyById() as $quote) {
                $write(route('quotes.show', $quote->slug));
            }
            echo '</urlset>';
        }, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
