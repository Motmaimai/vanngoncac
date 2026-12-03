<?php

namespace App\Services;

use App\Models\Author;
use App\Models\Character;
use App\Models\Quote;
use App\Models\Topic;
use App\Models\Work;
use App\Support\VietnameseSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class Library
{
    public const CATALOGS = [
        'chu-de' => [Topic::class, 'Chủ đề', 'topics'],
        'tac-pham' => [Work::class, 'Tác phẩm', 'work'],
        'tac-gia' => [Author::class, 'Tác giả', 'author'],
        'nhan-vat' => [Character::class, 'Nhân vật', 'character'],
    ];

    public function quotes(): Builder
    {
        return Quote::published()->with(['author', 'work', 'character']);
    }

    public function search(array $filters): Builder
    {
        $query = $this->quotes();
        $term = trim($filters['q'] ?? '');
        if ($term !== '') {
            $pattern = $this->searchPattern($term);
            $normalized = VietnameseSearch::normalize($term);
            $normalizedPattern = trim($normalized) !== '' ? $this->searchPattern($normalized) : null;
            $query->where(function (Builder $query) use ($pattern, $normalizedPattern) {
                $this->matchText($query, 'content', $pattern, $normalizedPattern);
                foreach (['work', 'author', 'character', 'topics'] as $relation) {
                    $query->orWhereHas($relation, fn (Builder $related) => $this->matchText($related, 'name', $pattern, $normalizedPattern));
                }
            });
        }

        foreach (self::CATALOGS as [, , $relation]) {
            $slug = $filters[$relation] ?? null;
            if ($slug !== null && $slug !== '') {
                $query->whereHas($relation, fn (Builder $related) => $related->where('slug', $slug));
            }
        }
        if (! empty($filters['status'])) {
            $query->where('verification_status', $filters['status']);
        }

        if (! empty($filters['type'])) {
            $query->where('literary_type', $filters['type']);
        }

        $order = ($filters['sort'] ?? null) === 'oldest' ? 'asc' : 'desc';

        return $query->orderBy('published_at', $order)->orderBy('id', $order);
    }

    private function searchPattern(string $term): string
    {
        return '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';
    }

    private function matchText(Builder $query, string $column, string $pattern, ?string $normalized): void
    {
        $query->where(function (Builder $query) use ($column, $pattern, $normalized) {
            $query->whereRaw("$column LIKE ? ESCAPE '!'", [$pattern]);
            if ($normalized !== null) {
                $query->orWhereRaw("search_text LIKE ? ESCAPE '!'", [$normalized]);
            }
        });
    }

    public function daily(): ?Quote
    {
        $day = now()->toDateString();
        $key = 'library.daily.'.$day;
        $id = Cache::get($key);
        if ($id === null) {
            $eligible = Quote::published();
            $count = $eligible->count();
            if ($count === 0) {
                return null;
            }
            $position = (int) (hexdec(substr(hash('sha256', $day), 0, 8)) % $count);
            $candidate = $eligible->orderBy('id')->offset($position)->value('id') ?? $this->search([])->value('id');
            if ($candidate === null) {
                return null;
            }
            Cache::add($key, $candidate, now()->endOfDay());
            $id = Cache::get($key, $candidate);
        }

        return $this->quotes()->find($id) ?? $this->search([])->first();
    }

    public function catalog(string $section): Builder
    {
        [$model] = self::CATALOGS[$section];

        return $model::query()->where(function (Builder $query) {
            $query->where('catalog_status', 'published')
                ->orWhere(fn (Builder $query) => $query->whereNull('catalog_status')
                    ->whereHas('quotes', fn (Builder $quotes) => $quotes->published()));
        })->orderBy('sort_order')->orderBy('name')->orderBy('id');
    }

    public function matchingProfiles(string $term): array
    {
        $pattern = $this->searchPattern($term);
        $normalized = VietnameseSearch::normalize($term);
        $matches = [];
        foreach (self::CATALOGS as $section => [, $label]) {
            $query = $this->catalog($section)->where(function (Builder $query) use ($pattern, $normalized) {
                $this->matchText($query, 'name', $pattern, $normalized !== '' ? $this->searchPattern($normalized) : null);
                $query->orWhereRaw("original_name LIKE ? ESCAPE '!'", [$pattern]);
            });
            foreach ($query->limit(3)->get(['name', 'slug']) as $entry) {
                $matches[] = [$label, $entry->name, route('catalog', [$section, $entry->slug])];
            }
        }

        return $matches;
    }
}
