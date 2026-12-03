<?php

namespace App\Services\Literature;

use App\Models\Author;
use App\Models\Character;
use App\Models\Topic;
use App\Models\Work;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;

class Dataset
{
    public const CATALOG = [
        'authors' => [Author::class, 10],
        'topics' => [Topic::class, 24],
        'works' => [Work::class, 30],
        'characters' => [Character::class, 20],
    ];

    public function read(string $file): array
    {
        return json_decode(file_get_contents(database_path("data/literature/{$file}.json")), true, flags: JSON_THROW_ON_ERROR);
    }

    public function validate(): array
    {
        $sources = $this->read('sources');
        $records = [];
        $errors = [];
        foreach ($sources as $key => $source) {
            if (! isset($source['label'], $source['kind'], $source['checked_on'])
                || ! filter_var($source['url'] ?? '', FILTER_VALIDATE_URL)
                || parse_url($source['url'], PHP_URL_SCHEME) !== 'https') {
                $errors[] = "Nguồn không hợp lệ: {$key}";
            }
        }

        foreach (self::CATALOG as $kind => [, $minimum]) {
            $rows = $this->read($kind);
            $records[$kind] = [];
            $names = $originals = $seo = [];
            if (count($rows) < $minimum) {
                $errors[] = "{$kind}: phải có ít nhất {$minimum} bản ghi.";
            }
            foreach ($rows as $record) {
                $slug = $record['slug'] ?? '';
                $validator = Validator::make($record, [
                    'slug' => ['required', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', 'max:255'],
                    'name' => 'required|string|max:255',
                    'original_name' => [$kind === 'topics' ? 'nullable' : 'required', 'string', 'max:255'],
                    'description' => 'required|string|min:100|max:4000',
                    'short_description' => 'required|string|min:70|max:600',
                    'meta_title' => 'required|string|max:80',
                    'meta_description' => 'required|string|min:70|max:180',
                    'artwork_key' => ['required', Rule::in(array_keys(Artwork::MOTIFS))],
                    'catalog_status' => ['required', Rule::in(['draft', 'published'])],
                    'sort_order' => 'required|integer|min:0|max:65535',
                    'refs' => 'required|array|min:1',
                    'refs.*' => ['required','distinct',Rule::in(array_keys($sources))],
                ]);
                if ($validator->fails()) {
                    $errors[] = "{$kind}/{$slug}: ".implode(' ', $validator->errors()->all());
                    continue;
                }

                $name = mb_strtolower($record['name']);
                $original = $record['original_name'] ?? null;
                $title = $record['meta_title'];
                if (isset($records[$kind][$slug]) || isset($names[$name]) || isset($seo[$title]) || ($original && isset($originals[$original]))) {
                    $errors[] = "{$kind}/{$slug}: trùng hồ sơ, tên gốc hoặc SEO.";
                }
                if (preg_match('/\blorem ipsum\b|\b(?:test author|example work|character 01)\b/i', implode(' ', [$record['name'], $record['description']]))) {
                    $errors[] = "{$kind}/{$slug}: văn bản mẫu không hợp lệ.";
                }
                $names[$name] = $seo[$title] = true;
                if ($original) {
                    $originals[$original] = true;
                }
                $records[$kind][$slug] = $record;
            }
        }

        foreach ($records['works'] as $slug => $record) {
            if (! isset($records['authors'][$record['author'] ?? '']) || ! is_array($record['topics'] ?? null)
                || ! $record['topics'] || array_diff($record['topics'], array_keys($records['topics']))) {
                $errors[] = "works/{$slug}: tác giả hoặc chủ đề không hợp lệ.";
            }
        }
        foreach ($records['characters'] as $slug => $record) {
            if (! isset($records['works'][$record['work'] ?? ''])) {
                $errors[] = "characters/{$slug}: tác phẩm không hợp lệ.";
            }
        }

        return [
            'records' => $records, 'sources' => $sources,
            'errors' => [...$errors, ...$this->verifyAssets($records)],
        ];
    }

    public function import(bool $fillMissing = false): array
    {
        $dataset = $this->validate();
        if ($dataset['errors']) {
            throw new RuntimeException(implode(PHP_EOL, $dataset['errors']));
        }

        return DB::transaction(function () use ($dataset, $fillMissing) {
            $ids = $counts = [];
            foreach (self::CATALOG as $kind => [$model]) {
                $counts[$kind] = ['created' => 0, 'updated' => 0, 'skipped' => 0];
                foreach ($dataset['records'][$kind] as $slug => $record) {
                    $attributes = Arr::except($record, ['slug', 'refs', 'author', 'topics', 'work']);
                    $attributes['references'] = array_map(fn ($ref) => $dataset['sources'][$ref], $record['refs']);
                    if ($kind === 'works') {
                        $attributes['author_id'] = $ids['authors'][$record['author']];
                    } elseif ($kind === 'characters') {
                        $attributes['work_id'] = $ids['works'][$record['work']];
                    }

                    $entry = $model::firstOrCreate(['slug' => $slug], $attributes);
                    $ids[$kind][$slug] = $entry->id;
                    $created = $entry->wasRecentlyCreated;
                    $updated = false;
                    if ($fillMissing && ! $created) {
                        $missing = array_filter(
                            Arr::except($attributes, ['name', 'catalog_status', 'sort_order', 'work_id', 'author_id']),
                            fn ($value, $field) => $value !== null && $entry->getAttribute($field) === null,
                            ARRAY_FILTER_USE_BOTH,
                        );
                        if ($missing) {
                            $entry->update($missing);
                            $updated = true;
                        }
                    }
                    $counts[$kind][$created ? 'created' : ($updated ? 'updated' : 'skipped')]++;

                    if ($kind === 'works' && $created) {
                        $entry->topics()->attach(array_map(fn ($topic) => $ids['topics'][$topic], $record['topics']));
                    }
                }
            }

            return $counts;
        }, attempts: 3);
    }

    private function verifyAssets(array $records): array
    {
        $errors = $seen = $files = [];
        foreach ($this->read('assets') as $asset) {
            $kind = $asset['entity_type'] ?? '';
            $slug = $asset['entity_slug'] ?? '';
            $slot = $asset['asset_type'] ?? '';
            $record = $records[$kind][$slug] ?? null;
            $file = $record && in_array($slot, ['primary', 'banner'], true)
                ? 'art/home/'.Artwork::MOTIFS[$record['artwork_key']][$slot === 'banner' ? 2 : 1] : null;
            if (! $file || $file !== ($asset['local_path'] ?? '') || isset($seen[$kind][$slug][$slot])) {
                $errors[] = "Ảnh khai báo sai hoặc trùng: {$kind}/{$slug}/{$slot}";
                continue;
            }
            $seen[$kind][$slug][$slot] = true;

            if (! array_key_exists($file, $files)) {
                $path = public_path($file);
                $image = is_file($path) ? @getimagesize($path) : false;
                $content = $image ? file_get_contents($path) : false;
                $decodes = $content && (! function_exists('imagecreatefromstring') || @imagecreatefromstring($content));
                $files[$file] = $decodes ? [$image[0], $image[1], $image['mime'], strlen($content), hash('sha256', $content)] : null;
            }

            if ($files[$file] !== [$asset['width'] ?? null, $asset['height'] ?? null, 'image/webp', $asset['file_size'] ?? null, $asset['checksum'] ?? null]
                || ($asset['verification_status'] ?? '') !== 'project_artwork'
                || ($asset['is_fallback'] ?? false) !== true
                || empty($asset['creator']) || empty($asset['attribution'])) {
                $errors[] = "Tệp hoặc xuất xứ ảnh không hợp lệ: {$kind}/{$slug}/{$slot}";
            }
        }
        foreach ($records as $kind => $rows) {
            foreach ($rows as $slug => $_) {
                if (! isset($seen[$kind][$slug]['primary'], $seen[$kind][$slug]['banner'])) {
                    $errors[] = "Thiếu ảnh hoặc banner: {$kind}/{$slug}";
                }
            }
        }

        return $errors;
    }
}
