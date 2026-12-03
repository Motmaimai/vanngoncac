<?php

namespace App\Services\Literature;

use App\Models\Quote;
use Illuminate\Contracts\Session\Session;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class RandomReading
{
    private const BAG_SIZE = 256;

    private const SESSION_KEY = 'random_reading.bag';

    public function eligible(): Builder
    {
        $published = Quote::published()->whereRaw("TRIM(content) <> ''");
        $reviewed = (clone $published)->whereIn('verification_status', ['verified', 'adapted', 'original']);

        if (app()->environment('local') && ! $reviewed->exists()) {
            return $published->where('verification_status', Quote::DEMO_STATUS);
        }

        return $reviewed;
    }

    public function draw(Session $session, int $limit, bool $prefetch = false): array
    {
        $query = $this->eligible();
        $hasNext = (clone $query)->orderBy('id')->offset(1)->limit(1)->exists();
        $state = $session->get(self::SESSION_KEY, ['remaining' => [], 'last' => null, 'pending' => [], 'visible' => null]);
        $skip = ! $prefetch && $hasNext ? $state['visible'] : null;
        $remaining = $state['remaining'];
        $pending = $state['pending'];
        $quotes = $prefetch ? collect() : $this->take($pending, $limit, $skip);
        if ($quotes->isEmpty()) {
            $quotes = $this->take($remaining, $limit, $skip);
            if ($quotes->isEmpty()) {
                $remaining = $this->newBag($state['last']);
                $quotes = $this->take($remaining, $limit, $skip);
            }
            $state['last'] = $quotes->last()?->id ?? $state['last'];
        }

        $session->put(self::SESSION_KEY, [
            'remaining' => $remaining,
            'last' => $state['last'],
            'pending' => $prefetch ? array_slice([...$pending, ...$quotes->pluck('id')], -10) : $pending,
            'visible' => $prefetch ? $state['visible'] : $quotes->first()?->id,
        ]);

        return [
            'quotes' => $quotes->map(fn (Quote $quote) => $this->serialize($quote))->values(),
            'hasNext' => $hasNext,
        ];
    }

    public function viewed(Session $session, int $id, bool $advance): void
    {
        $state = $session->get(self::SESSION_KEY);
        if ($state === null) {
            return;
        }

        $state['visible'] = $id;
        $index = $advance ? array_search($id, $state['pending'], true) : false;
        if ($index !== false) {
            $state['pending'] = array_slice($state['pending'], $index + 1);
        }
        $session->put(self::SESSION_KEY, $state);
    }

    private function take(array &$remaining, int $limit, ?int $skip = null): Collection
    {
        $quotes = collect();
        while ($remaining && $quotes->count() < $limit) {
            $ids = array_splice($remaining, 0, $limit - $quotes->count());
            $matches = $this->eligible()->whereKey($ids)->when($skip, fn (Builder $query) => $query->whereKeyNot($skip))
                ->with(['work:id,name', 'author:id,name', 'character:id,name'])->get()->keyBy('id');
            foreach ($ids as $id) {
                if ($quote = $matches->get($id)) {
                    $quotes->push($quote);
                }
            }
        }

        return $quotes;
    }

    private function newBag(?int $last): array
    {
        $eligible = $this->eligible();
        $first = (clone $eligible)->orderBy('id')->value('id');
        if ($first === null) {
            return [];
        }

        $lastId = (clone $eligible)->orderByDesc('id')->value('id');
        $pivot = random_int($first, $lastId);
        $fields = ['id', 'work_id', 'character_id'];
        $pool = (clone $eligible)->where('id', '>=', $pivot)->orderBy('id')->limit(self::BAG_SIZE)->get($fields);
        if ($pool->count() < self::BAG_SIZE) {
            $pool = $pool->concat($eligible->where('id', '<', $pivot)->orderBy('id')->limit(self::BAG_SIZE - $pool->count())->get($fields));
        }

        $shuffled = $pool->shuffle()->values();
        $bag = [];
        $previous = $shuffled->firstWhere('id', $last);
        while ($shuffled->isNotEmpty()) {
            $avoidRepeat = fn (Quote $quote) => $quote->id !== $previous?->id;
            $index = $shuffled->search(fn (Quote $quote) => $avoidRepeat($quote)
                && (! $quote->work_id || $quote->work_id !== $previous?->work_id)
                && (! $quote->character_id || $quote->character_id !== $previous?->character_id));
            if ($index === false) {
                $index = $shuffled->search($avoidRepeat);
            }
            $index = $index === false ? $shuffled->keys()->first() : $index;
            $previous = $shuffled->pull($index);
            $bag[] = $previous->id;
        }

        return $bag;
    }

    private function serialize(Quote $quote): array
    {
        return [
            'id' => $quote->id,
            'content' => $quote->content,
            'attribution' => match ($quote->verification_status) {
                'verified' => $quote->attribution(),
                'adapted' => $quote->work ? 'Phỏng theo '.$quote->work->name : null,
                Quote::DEMO_STATUS => $quote->attribution(),
                'original' => $quote->isEditorialReflection() ? $quote->attribution() : null,
                default => null,
            },
            'source_status' => Quote::STATUSES[$quote->verification_status],
        ];
    }
}
