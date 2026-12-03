<?php

namespace App\Services;

use App\Models\Quote;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class Homepage
{
    private const PHILOSOPHIES = [
        'nho-gia' => ['label' => 'Nho gia', 'art' => 'plum.webp', 'slugs' => ['nho-gia', 'nho-giao']],
        'dao-gia' => ['label' => 'Đạo gia', 'art' => 'mists.webp', 'slugs' => ['dao-gia', 'dao-giao']],
        'phat-gia' => ['label' => 'Phật gia', 'art' => 'pines.webp', 'slugs' => ['phat-gia', 'phat-giao']],
    ];

    public function __construct(private Library $library) {}

    public function sections(): array
    {
        $works = $this->featured('tac-pham', ['kiem-lai', 'co-chan-nhan', 'tien-nghich', 'tuyet-trung-han-dao-hanh'])
            ->with(['author', 'topics' => fn ($query) => $query->where('catalog_status', 'published')])->limit(5)->get();
        $characters = $this->featured('nhan-vat', ['te-tinh-xuan', 'thoi-sam', 'luc-tram', 'tran-binh-an', 'phuong-nguyen', 'vuong-lam'])
            ->with('work')->limit(5)->get();
        $topics = $this->featured('chu-de', ['nhan-sinh', 'kiem-dao', 'tieu-dao', 'chap-niem', 'truong-thanh', 'co-doc', 'nhan-tinh', 'buong-bo', 'doc-sach', 'thien-ha', 'tu-hanh', 'lua-chon-va-he-qua'])
            ->limit(12)->get();
        $daily = $this->library->daily();
        $curated = $this->library->search([])
            ->when($daily, fn (Builder $query, Quote $quote) => $query->whereKeyNot($quote->id))
            ->limit(6)->get();
        $philosophies = $this->library->catalog('chu-de')
            ->whereHas('quotes', fn (Builder $query) => $query->published())
            ->whereIn('slug', array_merge(...array_column(self::PHILOSOPHIES, 'slugs')))
            ->get()->keyBy('slug');

        $workTopics = DB::table('topics')
            ->join('quote_topic', 'quote_topic.topic_id', '=', 'topics.id')
            ->joinSub(
                Quote::published()->whereIn('work_id', $works->modelKeys())->select('id', 'work_id'),
                'published_quotes', 'published_quotes.id', '=', 'quote_topic.quote_id'
            )
            ->select('published_quotes.work_id', 'topics.slug', 'topics.name')
            ->selectRaw('count(*) as appearances')
            ->groupBy('published_quotes.work_id', 'topics.slug', 'topics.name')
            ->orderByDesc('appearances')->orderBy('topics.name')->get()->groupBy('work_id');

        return [
            'daily' => $daily,
            'works' => $works,
            'workTopics' => $workTopics,
            'characters' => $characters,
            'topics' => $topics,
            'curated' => $curated,
            'philosophies' => collect(self::PHILOSOPHIES)->map(function (array $definition) use ($philosophies) {
                $topic = null;
                foreach ($definition['slugs'] as $slug) {
                    if ($philosophies->has($slug)) {
                        $topic = $philosophies->get($slug);
                        break;
                    }
                }

                return $topic ? ['topic' => $topic, 'label' => $definition['label'], 'art' => $definition['art']] : null;
            })->filter(),
        ];
    }

    private function featured(string $section, array $priority): Builder
    {
        $position = implode(' ', array_map(fn (int $index) => 'when ? then '.$index, array_keys($priority)));

        return $this->library->catalog($section)->reorder()
            ->withCount(['quotes as published_count' => fn (Builder $query) => $query->published()])
            ->orderByRaw('case slug '.$position.' else '.count($priority).' end', $priority)
            ->orderByDesc('published_count')->orderBy('name')->orderBy('id');
    }
}
