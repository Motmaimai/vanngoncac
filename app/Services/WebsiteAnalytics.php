<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class WebsiteAnalytics
{
    private const RANDOM_EVENTS = [
        'open' => 'random_reading_opened',
        'next' => 'random_quote_next',
        'previous' => 'random_quote_previous',
        'exit' => 'random_reading_exited',
    ];

    public const CONTENT = [
        'quote' => 'Câu văn',
        'tac-pham' => 'Tác phẩm',
        'tac-gia' => 'Tác giả',
        'nhan-vat' => 'Nhân vật',
        'chu-de' => 'Chủ đề',
    ];

    public function record(string $kind, string $slug): void
    {
        $this->increment([[$kind, $slug]]);
    }

    public function countsRequest(Request $request): bool
    {
        return ! $request->user()?->is_admin
            && $request->header('Sec-GPC') !== '1' && $request->header('DNT') !== '1'
            && ! preg_match('/bot\b|crawler|spider|headless|preview/i', (string) $request->userAgent())
            && ! str_contains(strtolower($request->header('Sec-Purpose', '').' '.$request->header('Purpose', '')), 'prefetch');
    }

    public function recordRandomReading(string $event, ?string $slug): void
    {
        if ($event !== 'exit' && $slug === null) {
            return;
        }

        $metrics = [[self::RANDOM_EVENTS[$event], '']];
        if ($slug !== null) {
            $metrics[] = ['random_quote_viewed', $slug];
        }

        $this->increment($metrics);
    }

    private function increment(array $metrics): void
    {
        $day = today()->toDateString();
        try {
            DB::table('website_metrics')->upsert(
                array_map(fn (array $metric) => ['day' => $day, 'kind' => $metric[0], 'slug' => $metric[1], 'views' => 1], $metrics),
                ['day', 'kind', 'slug'],
                ['views' => DB::raw('website_metrics.views + 1')],
            );
        } catch (QueryException $exception) {
            report($exception);
        }
    }

    public function report(int $days, string $kind, Library $library): array
    {
        $end = CarbonImmutable::today();
        $start = $end->subDays($days - 1);
        $period = DB::table('website_metrics')->whereBetween('day', [$start->toDateString(), $end->toDateString()]);
        $reading = (clone $period)->whereIn('kind', [...array_values(self::RANDOM_EVENTS), 'random_quote_viewed'])
            ->selectRaw('kind, SUM(views) AS total')->groupBy('kind')->pluck('total', 'kind');
        $window = $period->whereNotIn('kind', array_values(self::RANDOM_EVENTS));
        $byDay = (clone $window)->selectRaw('day, SUM(views) AS total')->groupBy('day')->pluck('total', 'day');
        $byKind = (clone $window)->selectRaw('kind, SUM(views) AS total')->groupBy('kind')->pluck('total', 'kind');

        $content = $kind === 'quote' ? $library->quotes() : $library->catalog($kind);
        $table = $content->getModel()->getTable();
        $top = $window->whereIn('kind', $kind === 'quote' ? ['quote', 'random_quote_viewed'] : [$kind])
            ->selectRaw('slug, SUM(views) AS total')->groupBy('slug');
        $ranking = $content->reorder()->joinSub($top, 'ranking', fn ($join) => $join->on($table.'.slug', '=', 'ranking.slug'))
            ->withoutEagerLoads()
            ->orderByDesc('ranking.total')->orderBy($table.'.slug')->limit(10)
            ->get([$table.'.slug', $table.'.'.($kind === 'quote' ? 'content' : 'name'), 'ranking.total'])
            ->map(fn ($item) => [
                'title' => $kind === 'quote' ? $item->content : $item->name,
                'url' => $kind === 'quote' ? route('quotes.show', $item->slug) : route('catalog', [$kind, $item->slug]),
                'total' => (int) $item->total,
            ]);

        return [
            'views' => $byDay->sum(),
            'reads' => $byKind->only([...array_keys(self::CONTENT), 'random_quote_viewed'])->sum(),
            'randomReading' => $reading,
            'searches' => (int) ($byKind['search'] ?? 0),
            'peak' => max(1, (int) $byDay->max()),
            'series' => collect(range(0, $days - 1))->map(function (int $offset) use ($start, $byDay) {
                $day = $start->addDays($offset);
                return ['day' => $day->format('d/m'), 'total' => (int) ($byDay[$day->toDateString()] ?? 0)];
            }),
            'ranking' => $ranking,
        ];
    }
}
