<?php

namespace App\Services\Literature;

use App\Services\Library;
use App\Support\VietnameseSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

final class Universe
{
    public const PAGES = [
        'tac-gia' => ['Văn nhân các', 'Những người kiến tạo thế giới', 'Người cầm bút kiến tạo thế giới, người đọc sách tìm thấy chính mình.', 'plum-reader.webp'],
        'nhan-vat' => ['Quần anh phổ', 'Những nhân vật bất hủ', 'Giữa vạn nẻo nhân gian, có những người chỉ tồn tại trong trang sách, nhưng lại sống mãi trong lòng người.', 'mountain-traveler.webp'],
        'tac-pham' => ['Vạn quyển thư', 'Những thế giới văn chương', 'Mỗi trang sách là một thế giới, mỗi thế giới là một cuộc đời.', 'river.webp'],
        'chu-de' => ['Bách gia tư tưởng', 'Tìm một lời đồng điệu', 'Khám phá những tư tưởng, đạo lý và cảm ngộ nhân sinh ẩn sau từng câu văn.', 'pines.webp'],
    ];

    public const GROUPS = [
        'triet-hoc' => ['Triết học và tư tưởng', ['nho-gia','dao-gia','phat-gia','dai-dao','thien-dao','nhan-tinh']],
        'nhan-sinh' => ['Nhân sinh và cảm ngộ', ['nhan-sinh','truong-thanh','co-doc','buong-bo','tieu-dao','chap-niem']],
        'the-su' => ['Đạo lý và thế sự', ['nhan-tinh-the-su','thien-ac','lua-chon-va-he-qua','trach-nhiem','duoc-va-mat','nhan-qua']],
        'van-hoc' => ['Văn học và tu hành', ['kiem-dao','tu-hanh','doc-sach','giang-ho','sinh-tu','nghich-thien']],
    ];

    public function __construct(private Library $library) {}

    public function profiles(string $section): Builder
    {
        $query = $this->library->catalog($section)->withCount(['quotes' => fn ($quotes) => $quotes->published()]);
        return match ($section) {
            'tac-gia' => $query
                ->withCount(['works' => fn ($works) => $works->whereIn('works.id', $this->publicKeys('tac-pham'))])
                ->with(['works' => fn ($works) => $works->whereIn('works.id', $this->publicKeys('tac-pham'))->orderBy('sort_order')->orderBy('id')->limit(3)]),
            'tac-pham' => $query->with('author')->withCount([
                'characters' => fn ($characters) => $characters->whereIn('characters.id', $this->publicKeys('nhan-vat')),
                'topics' => fn ($topics) => $topics->whereIn('topics.id', $this->publicKeys('chu-de')),
            ]),
            'nhan-vat' => $query->with('work.author'),
            default => $query,
        };
    }

    private function publicKeys(string $section): Builder
    {
        $query = $this->library->catalog($section);

        return $query->reorder()->select($query->qualifyColumn('id'));
    }

    public function listing(string $section, Request $request): array
    {
        $filters = [];
        foreach (['q', 'sort', 'work', 'author', 'topic', 'group'] as $key) {
            $value = $request->query($key);
            $filters[$key] = is_string($value) ? mb_substr(trim($value), 0, 120) : '';
        }
        $options = match ($section) {
            'nhan-vat' => ['work' => 'Tác phẩm', 'author' => 'Tác giả', 'topic' => 'Chủ đề'],
            'tac-pham' => ['author' => 'Tác giả', 'topic' => 'Chủ đề'],
            'chu-de' => ['group' => 'Nhóm chủ đề'],
            default => [],
        };
        $query = $this->profiles($section);
        $featured = $section === 'chu-de'
            ? (clone $query)->whereIn('slug', ['nho-gia','dao-gia','phat-gia'])->get()->sortBy(fn ($item) => array_search($item->slug, ['nho-gia','dao-gia','phat-gia'], true))
            : (clone $query)->limit(match ($section) {'nhan-vat' => 5, 'tac-gia' => 2, default => 1})->get();

        if ($filters['q'] !== '') {
            $raw = $filters['q'];
            $normalized = VietnameseSearch::normalize($raw);
            $pattern = fn (string $text) => '%'.strtr($text, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $match = function ($names) use ($raw, $normalized, $pattern) {
                $names->whereRaw("name LIKE ? ESCAPE '!'", [$pattern($raw)])
                    ->orWhereRaw("original_name LIKE ? ESCAPE '!'", [$pattern($raw)]);
                if ($normalized !== '') {
                    $names->orWhereRaw("search_text LIKE ? ESCAPE '!'", [$pattern($normalized)]);
                }
            };
            $query->where(function ($names) use ($match, $section) {
                $names->where($match);
                if ($section === 'tac-gia') {
                    $names->orWhereHas('works', fn ($works) => $works->whereIn('works.id', $this->library->catalog('tac-pham')->reorder()->select('works.id'))->where($match));
                }
            });
        }

        $choices = [];
        foreach ($options as $key => $label) {
            if ($key === 'group') {
                $choices[$key] = [$label, collect(self::GROUPS)->map(fn ($group) => $group[0])];
                if (isset(self::GROUPS[$filters[$key]])) {
                    $query->whereIn('slug', self::GROUPS[$filters[$key]][1]);
                }
                continue;
            }
            $type = ['work' => 'tac-pham', 'author' => 'tac-gia', 'topic' => 'chu-de'][$key];
            $public = $this->library->catalog($type);
            $choices[$key] = [$label, (clone $public)->reorder('name')->pluck('name', 'slug')];
            if ($filters[$key] === '') {
                continue;
            }
            $relation = $section === 'nhan-vat'
                ? ['work' => 'work', 'author' => 'work.author', 'topic' => 'work.topics'][$key]
                : ['author' => 'author', 'topic' => 'topics'][$key];
            $query->whereHas($relation, fn ($related) => $related->whereIn($related->qualifyColumn('id'), $public->reorder()->where('slug', $filters[$key])->select($public->qualifyColumn('id'))));
        }

        match ($filters['sort']) {
            'name' => $query->reorder('name')->orderBy('id'),
            'quotes' => $query->reorder()->orderByDesc('quotes_count')->orderBy('id'),
            default => null,
        };
        $active = array_filter(array_intersect_key($filters, array_flip(['q', 'sort', ...array_keys($options)])), fn ($value) => $value !== '');
        $items = $query->paginate(18)->appends($active);
        $collections = collect();
        if ($section === 'chu-de' && $active === []) {
            $topics = $this->profiles($section)->get()->keyBy('slug');
            foreach (self::GROUPS as [$label, $slugs]) {
                $collections->put($label, $topics->only($slugs));
                $topics = $topics->except($slugs);
            }
            $collections->put('Chủ đề khác', $topics);
        }
        return compact('items', 'choices', 'filters', 'featured', 'active', 'collections');
    }

    public function related(string $section, $entry): array
    {
        $sets = [];
        $add = function (string $type, string $title, Builder $query) use (&$sets) {
            $records = $query->limit(6)->get();
            if ($records->isNotEmpty()) {
                $sets[] = [$type, $title, $records];
            }
        };
        $works = $this->profiles('tac-pham');
        $characters = $this->profiles('nhan-vat');
        $authors = $this->profiles('tac-gia');
        $topics = $this->profiles('chu-de');
        if ($section === 'tac-gia') {
            $add('tac-pham', 'Danh mục tác phẩm', (clone $works)->where('author_id', $entry->id));
            $add('nhan-vat', 'Nhân vật trong các tác phẩm', $characters->whereIn('work_id', $this->publicKeys('tac-pham')->where('author_id', $entry->id)));
        }
        if ($section === 'tac-pham') {
            $add('nhan-vat', 'Nhân vật trong tác phẩm', $characters->where('work_id', $entry->id));
            $add('chu-de', 'Chủ đề liên quan', $topics->whereHas('works', fn ($query) => $query->whereKey($entry->id)));
            if ($entry->author_id) {
                $add('tac-gia', 'Người cầm bút', $authors->whereKey($entry->author_id));
                $add('tac-pham', 'Cùng tác giả', $works->where('author_id', $entry->author_id)->whereKeyNot($entry->id));
            }
        }
        if ($section === 'nhan-vat' && $entry->work_id) {
            $add('tac-pham', 'Thế giới của nhân vật', $works->whereKey($entry->work_id));
            if ($entry->work?->author_id) {
                $add('tac-gia', 'Người cầm bút', $authors->whereKey($entry->work->author_id));
            }
            $add('nhan-vat', 'Nhân vật cùng tác phẩm', $characters->where('work_id', $entry->work_id)->whereKeyNot($entry->id));
            $add('chu-de', 'Chủ đề trong văn phong của nhân vật', $topics->whereHas('quotes', fn ($query) => $query->published()->where('character_id', $entry->id)));
        }
        if ($section === 'chu-de') {
            $add('tac-pham', 'Thế giới văn chương liên quan', $works->whereHas('topics', fn ($query) => $query->whereKey($entry->id)));
            $add('nhan-vat', 'Nhân vật trong tuyển tập', $characters->whereHas('quotes', fn ($query) => $query->published()->whereHas('topics', fn ($topics) => $topics->whereKey($entry->id))));
            $add('chu-de', 'Chủ đề đồng điệu', $topics->whereKeyNot($entry->id)->whereHas('works', fn ($query) => $query->whereHas('topics', fn ($related) => $related->whereKey($entry->id))));
        }
        return $sets;
    }
}
