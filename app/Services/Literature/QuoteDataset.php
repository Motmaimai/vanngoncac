<?php

namespace App\Services\Literature;

use App\Models\Quote;
use App\Models\Topic;
use App\Models\Work;
use App\Support\VietnameseSearch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RuntimeException;

final class QuoteDataset
{
    public const DIRECTORY = 'database/data/quote-research';

    public function __construct(private ?string $directory = null) {}

    private function root(): string
    {
        return $this->directory ?? base_path(self::DIRECTORY);
    }

    public function read(string $file): array
    {
        $path = $this->root().'/'.$file;
        if (! is_file($path)) {
            throw new RuntimeException("Thiếu tệp dữ liệu: {$file}");
        }
        try {
            $data = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new RuntimeException("{$file}: ".$exception->getMessage(), previous: $exception);
        }
        if (! is_array($data)) {
            throw new RuntimeException("Dữ liệu không hợp lệ: {$file}");
        }

        return $data;
    }

    public function inventory(): array
    {
        $manifest = $this->read('manifest.json');
        $database = Work::with(['author:id,slug,name', 'characters:id,work_id,slug,name,original_name'])
            ->withCount(['quotes', 'quotes as verified_count' => fn ($query) => $query->where('verification_status', 'verified'),
                'quotes as unverified_count' => fn ($query) => $query->where('verification_status', 'unverified'),
                'quotes as demo_count' => fn ($query) => $query->where('verification_status', Quote::DEMO_STATUS)])
            ->get()->keyBy('slug');

        foreach ($database as $slug => $work) {
            $manifest[$slug] ??= ['work_title' => $work->name, 'target_min' => 100, 'target_max' => 200, 'status' => 'pending'];
            $manifest[$slug]['database'] = [
                'id' => $work->id, 'title' => $work->name, 'original_name' => $work->original_name,
                'author_slug' => $work->author?->slug, 'characters' => $work->characters->map->only(['slug', 'name', 'original_name'])->all(),
                'total' => $work->quotes_count, 'verified' => $work->verified_count, 'unverified' => $work->unverified_count, 'demo' => $work->demo_count,
            ];
        }

        return $manifest;
    }

    public function inspect(?string $only): array
    {
        $manifest = $this->inventory();
        if ($only !== null && ! isset($manifest[$only])) {
            throw new RuntimeException("Không có tác phẩm {$only} trong inventory.");
        }
        $files = $only === null ? $manifest : [$only => $manifest[$only]];
        $sources = $this->read('sources.json');
        $errors = $warnings = $ready = $summaries = $seen = $hashes = $existingDuplicates = [];
        if ($only === null) {
            $paths = glob($this->root().'/quotes/*.json') ?: [];
            $unlisted = array_diff(array_map(fn ($path) => basename($path, '.json'), $paths), array_keys($manifest));
            foreach ($unlisted as $slug) {
                $errors[] = "Tệp {$slug} chưa có trong manifest.";
            }
        }
        $existing = [];
        foreach (Quote::query()->select('id', 'slug', 'content')->lazyById(500) as $quote) {
            $existing[$quote->slug] = true;
            $hash = self::hash($quote->content);
            if (isset($hashes[$hash])) {
                $existingDuplicates[] = [$hashes[$hash], $quote->slug];
            } else {
                $hashes[$hash] = $quote->slug;
            }
        }
        $works = Work::whereIn('slug', array_keys($files))->get()->keyBy('slug');
        $topics = Topic::pluck('id', 'slug');
        $now = now();
        foreach ($files as $slug => $entry) {
            $records = $this->read('quotes/'.$slug.'.json');
            if (! array_is_list($records)) {
                throw new RuntimeException("{$slug}: cần một danh sách bản ghi.");
            }
            $stats = ['new' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => 0, 'duplicates' => 0];
            $tokens = [];
            foreach ($records as $row) {
                $validation = Validator::make(is_array($row) ? $row : [], [
                    'stable_key' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
                    'title' => 'required|string|max:80',
                    'content' => 'required|string|max:8000',
                    'interpretation' => 'required|string|max:2000',
                    'reflection' => 'required|string|max:2000',
                    'topic_slugs' => 'required|array|min:1|max:4',
                    'topic_slugs.*' => 'required|string|distinct',
                    'content_type' => 'required|in:editorial_reflection,public_domain_quotation',
                    'source_id' => 'required|string',
                    'chapter' => 'nullable|string|max:255|required_if:content_type,public_domain_quotation',
                    'seo_description' => 'required|string|max:180',
                    'language' => 'required|in:vi',
                    'author_slug' => 'prohibited',
                    'character_slug' => 'prohibited',
                    'publication_status' => 'prohibited',
                ]);
                $key = is_array($row) && is_string($row['stable_key'] ?? null) ? $row['stable_key'] : $slug;
                $problems = $validation->errors()->all();
                if ($problems === []) {
                    $row = $validation->validated();
                    $source = $sources[$row['source_id']] ?? null;
                    $work = $works->get($slug);
                    $verified = $row['content_type'] === 'public_domain_quotation';
                    if (! str_starts_with($key, $slug.'-') || isset($seen[$key])) {
                        $problems[] = 'Stable key sai phạm vi hoặc trùng.';
                    }
                    $seen[$key] = true;
                    if (! $work || $work->author_id === null
                        || (! empty($entry['author_slug']) && ($entry['database']['author_slug'] ?? null) !== $entry['author_slug'])) {
                        $problems[] = 'Tác phẩm hoặc quan hệ tác giả thiếu hoặc không khớp.';
                    }
                    if (array_diff($row['topic_slugs'], $topics->keys()->all())) {
                        $problems[] = 'Chủ đề chưa tồn tại.';
                    }
                    if (! $source || ! filter_var($source['url'] ?? '', FILTER_VALIDATE_URL)
                        || parse_url($source['url'], PHP_URL_SCHEME) !== 'https'
                        || ! in_array($row['source_id'], $entry['source_ids'] ?? [], true)
                        || ($verified && ($source['rights'] ?? '') !== 'public_domain')) {
                        $problems[] = 'Nguồn thiếu, ngoài hồ sơ hoặc chưa đủ quyền sử dụng.';
                    }
                    if (preg_match('/lorem ipsum|đang cập nhật|TODO|nội dung mẫu|chưa có nội dung/iu', $row['content'].' '.$row['reflection'])) {
                        $problems[] = 'Phát hiện nội dung giữ chỗ.';
                    }
                    if ($problems === []) {
                        $hash = self::hash($row['content']);
                        if ($hash === hash('sha256', '')) {
                            $problems[] = 'Nội dung rỗng sau chuẩn hóa.';
                        } elseif (isset($hashes[$hash]) && $hashes[$hash] !== $key && ! isset($existing[$key])) {
                            $stats['duplicates']++;
                            $problems[] = 'Trùng nội dung với '.$hashes[$hash].'.';
                        } else {
                            $hashes[$hash] ??= $key;
                            $words = array_unique(explode(' ', self::normalize($row['content'])));
                            foreach ($tokens as $otherKey => $other) {
                                $union = count(array_unique([...$words, ...$other]));
                                if ($union && count(array_intersect($words, $other)) / $union >= .78) {
                                    $warnings[] = "{$key}: gần trùng {$otherKey}.";
                                }
                            }
                            $tokens[$key] = $words;
                            if (isset($existing[$key])) {
                                $stats['skipped']++;
                                continue;
                            }
                            $stats['new']++;
                            $ready[$slug][] = [
                                'quote' => [
                                    'slug' => $key, 'content' => $row['content'], 'search_text' => VietnameseSearch::normalize($row['content']),
                                    'work_id' => $work->id, 'author_id' => $verified ? $work->author_id : null, 'character_id' => null,
                                    'verification_status' => $verified ? 'verified' : 'original',
                                    'source_url' => $verified ? $source['url'] : null, 'chapter_reference' => $row['chapter'] ?? null,
                                    'verification_note' => $verified ? $source['notes'] : 'Cảm ngộ do thư viện biên tập. Tác phẩm liên kết dùng để tham chiếu.',
                                    'commentary' => $row['interpretation']."\n\n".$row['reflection'],
                                    'publication_status' => 'published', 'published_at' => $now,
                                    'literary_type' => $verified ? 'poetry' : 'reflection', 'created_at' => $now, 'updated_at' => $now,
                                ],
                                'topics' => $topics->only($row['topic_slugs'])->values()->all(),
                            ];
                        }
                    }
                }
                if ($problems !== []) {
                    $errors[] = $key.': '.implode(' ', $problems);
                    $stats['errors']++;
                }
            }
            $summaries[$slug] = $stats;
        }

        return compact('errors', 'warnings', 'ready', 'summaries', 'existingDuplicates');
    }

    public function import(array $ready): int
    {
        return DB::transaction(function () use ($ready) {
            $count = 0;
            foreach ($ready as $rows) {
                foreach (array_chunk($rows, 75) as $batch) {
                    $quotes = array_column($batch, 'quote');
                    DB::table('quotes')->insert($quotes);
                    $ids = Quote::whereIn('slug', array_column($quotes, 'slug'))->pluck('id', 'slug');
                    $pivot = [];
                    foreach ($batch as $row) {
                        foreach ($row['topics'] as $topic) {
                            $pivot[] = ['quote_id' => $ids[$row['quote']['slug']], 'topic_id' => $topic];
                        }
                    }
                    DB::table('quote_topic')->insert($pivot);
                    $count += count($quotes);
                }
            }

            return $count;
        });
    }

    private static function hash(string $content): string
    {
        return hash('sha256', self::normalize($content));
    }

    private static function normalize(string $content): string
    {
        if (class_exists(\Normalizer::class)) {
            $content = \Normalizer::normalize($content) ?: $content;
        }

        return trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', ' ', Str::lower($content)) ?? '');
    }
}
