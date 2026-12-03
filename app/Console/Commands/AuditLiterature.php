<?php

namespace App\Console\Commands;

use App\Services\Literature\Artwork;
use App\Services\Literature\Dataset;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class AuditLiterature extends Command
{
    protected $signature = 'literature:audit {--strict : Trả mã lỗi khi có hồ sơ thiếu hoặc dữ liệu sai}';

    protected $description = 'Đối chiếu dataset, hồ sơ đã nhập, quan hệ, SEO và ảnh';

    public function handle(Dataset $dataset): int
    {
        $data = $dataset->validate();
        foreach ($data['errors'] as $error) {
            $this->error('FAIL · '.$error);
        }
        if ($data['errors']) {
            return self::FAILURE;
        }

        $failures = 0;
        $rows = [];
        foreach (Dataset::CATALOG as $kind => [$model]) {
            $expected = $data['records'][$kind];
            $actual = $model::whereIn('slug', array_keys($expected))->get();
            $missing = count($expected) - $actual->count();
            $fallbacks = $metadataMissing = $relations = $broken = 0;
            $field = match ($kind) {
                'works' => 'cover_path',
                'topics' => 'thumbnail_path',
                default => 'portrait_path',
            };

            foreach ($actual as $entry) {
                if (! $entry->$field || ! $entry->banner_path) {
                    $fallbacks++;
                }
                if (! $entry->short_description || ! $entry->description || ! $entry->meta_title || ! $entry->meta_description || ! $entry->references) {
                    $metadataMissing++;
                }
                if (($kind === 'works' && ! $entry->author_id) || ($kind === 'characters' && ! $entry->work_id)) {
                    $relations++;
                }
                foreach ([$entry->$field, $entry->banner_path] as $path) {
                    if ($path && ! Storage::disk('local')->exists($path)) {
                        $broken++;
                    }
                }
                if ((! $entry->$field || ! $entry->banner_path) && ! isset(Artwork::MOTIFS[$entry->artwork_key])) {
                    $broken++;
                }
            }

            $failures += $missing + $metadataMissing + $relations + $broken;
            $rows[] = [$kind, count($expected), $missing, $metadataMissing, $relations, $broken, $fallbacks];
        }

        $this->table(['Nhóm', 'Dataset', 'Thiếu hồ sơ', 'Thiếu metadata', 'Thiếu quan hệ', 'Ảnh lỗi', 'Dùng fallback'], $rows);
        if ($failures) {
            $this->warn('Có hồ sơ cần bổ sung. Đối chiếu cả những bản ghi có trước lần nhập.');
        } else {
            $this->info('PASS · Hồ sơ và manifest hợp lệ. WARNING · Còn dùng tranh thay thế.');
        }

        return $failures && $this->option('strict') ? self::FAILURE : self::SUCCESS;
    }
}
