<?php

namespace App\Services;

use App\Services\Literature\Artwork;

use App\Models\Quote;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class QuoteDiscovery
{
    public function __construct(private Library $library) {}

    public function archive(array $filters): array
    {
        $groups = [];
        foreach (Library::CATALOGS as $section => [, $label, $relation]) {
            $groups[$relation] = [$label, $this->library->catalog($section)->pluck('name', 'slug')->all()];
        }
        $groups['type'] = ['Loại văn phong', Quote::TYPES];
        $groups['status'] = ['Trạng thái nguồn', Quote::STATUSES];
        $groups = array_replace(array_flip(['work', 'character', 'author', 'topics', 'type', 'status']), $groups);

        $quotes = $this->library->search($filters)->with(['topics', 'images'])->paginate(12)->appends($filters);
        abort_if($quotes->currentPage() > $quotes->lastPage(), 404);
        $worlds = $this->library->catalog('tac-pham')->limit(8)->get();

        return [
            'quotes' => $quotes,
            'groups' => $groups,
            'worlds' => $worlds,
            'filters' => $filters,
            'profiles' => isset($filters['q']) ? $this->library->matchingProfiles($filters['q']) : [],
            'cards' => $quotes->getCollection()->mapWithKeys(fn (Quote $quote) => [$quote->id => $this->card($quote)]),
        ];
    }

    public function context(Quote $quote, bool $preview): array
    {
        $quote->loadMissing(['author', 'work.author', 'character.work', 'topics', 'images']);
        $counts = [];
        foreach (['character', 'work'] as $relation) {
            $counts[$relation] = $quote->$relation?->quotes()->published()->count();
        }

        $related = collect();
        $neighbors = ['before' => null, 'after' => null];
        if (! $preview) {
            $queries = [];
            if ($quote->character_id) {
                $queries['Cùng nhân vật'] = ['character_id', $quote->character_id];
            }
            if ($quote->work_id) {
                $queries['Cùng tác phẩm'] = ['work_id', $quote->work_id];
            }
            if ($quote->topics->isNotEmpty()) {
                $queries['Cùng chủ đề'] = null;
            }
            $used = [$quote->id];
            foreach ($queries as $label => $match) {
                $query = $this->library->search([])->with(['topics', 'images'])->whereNotIn('quotes.id', $used);
                $items = ($match ? $query->where(...$match) : $query->whereHas('topics', fn (Builder $query) => $query->whereKey($quote->topics->modelKeys())))
                    ->limit(1)->get();
                if ($items->isNotEmpty()) {
                    $related[$label] = $items->map(fn (Quote $item) => $this->card($item));
                    array_push($used, ...$items->modelKeys());
                }
            }
            foreach (['before' => ['<', 'desc'], 'after' => ['>', 'asc']] as $direction => [$operator, $order]) {
                $neighbors[$direction] = $this->neighbor($quote, $operator, $order);
            }
        }

        return ['relatedGroups' => $related, 'neighbors' => $neighbors, 'counts' => $counts, 'art' => $this->card($quote)];
    }

    private function neighbor(Quote $quote, string $operator, string $order): ?Quote
    {
        $query = Quote::published()
            ->where(fn (Builder $q) => $q->where('published_at', $operator, $quote->published_at)
                ->orWhere(fn (Builder $q) => $q->where('published_at', $quote->published_at)->where('id', $operator, $quote->id)))
            ->orderBy('published_at', $order)->orderBy('id', $order);

        foreach (['work_id', 'character_id'] as $field) {
            if ($quote->$field && ($neighbor = (clone $query)->where($field, $quote->$field)->first())) {
                return $neighbor;
            }
        }

        return $query->first();
    }

    private function card(Quote $quote): array
    {
        $disk = Storage::disk('local');
        $art = $quote->images->first(fn ($image) => $disk->exists($image->path));
        $portrait = $quote->character ? Artwork::uploadedUrl($quote->character, 'nhan-vat') : null;
        $cover = $quote->work ? Artwork::uploadedUrl($quote->work, 'tac-pham') : null;

        return [
            'quote' => $quote,
            'artwork' => $art ? route('quotes.image', $art) : null,
            'alt' => $art?->alt,
            'portrait' => $portrait,
            'cover' => $cover,
            'variant' => $quote->is_featured ? 'featured' : ($art ? 'artwork' : ($portrait ? 'character' : 'editorial')),
        ];
    }
}
