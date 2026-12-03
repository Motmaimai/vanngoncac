<?php

namespace App\Console\Commands;

use App\Services\Literature\QuoteDataset;
use Illuminate\Console\Command;
use JsonException;
use RuntimeException;

class LiteratureQuotes extends Command
{
    protected $signature = 'literature:quotes {operation=report : inventory, validate, seed, report hoặc duplicates}
        {--work= : Slug tác phẩm} {--all : Chọn toàn bộ tác phẩm} {--dry-run : Kiểm tra mà không ghi dữ liệu}
        {--json : Xuất inventory ở dạng JSON}';

    protected $description = 'Rà soát và nhập bộ câu văn theo tác phẩm';

    public function handle(QuoteDataset $dataset): int
    {
        $operation = $this->argument('operation');
        $work = $this->option('work');
        if (! in_array($operation, ['inventory', 'validate', 'seed', 'report', 'duplicates'], true)
            || ($work && ! preg_match('/^[a-z0-9-]+$/D', $work)) || ($work && $this->option('all'))
            || ($operation === 'seed' && ! $work && ! $this->option('all'))) {
            $this->error('Chọn thao tác hợp lệ. Khi seed, chỉ rõ --work hoặc --all.');

            return self::INVALID;
        }

        try {
            if (in_array($operation, ['inventory', 'report'], true)) {
                $inventory = $dataset->inventory();
                if ($work && ! isset($inventory[$work])) {
                    $this->error('Không tìm thấy tác phẩm.');

                    return self::FAILURE;
                }
                if ($work) {
                    $inventory = [$work => $inventory[$work]];
                }
                if ($this->option('json')) {
                    $this->line(json_encode($inventory, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));

                    return self::SUCCESS;
                }
                $rows = [];
                foreach ($inventory as $slug => $entry) {
                    $current = $entry['current_count'] ?? 0;
                    $rows[] = [$slug, $entry['work_title'], $entry['database']['total'] ?? 0, $entry['database']['verified'] ?? 0,
                        $entry['database']['unverified'] ?? 0, $entry['database']['demo'] ?? 0, $current, max(0, $entry['target_min'] - $current), $entry['status']];
                }
                $this->table(['Slug', 'Tác phẩm', 'Đang có', 'Đã xác minh', 'Chưa xác minh', 'Câu mẫu', 'Bản mới', 'Thiếu so với mục tiêu', 'Nghiên cứu'], $rows);

                return self::SUCCESS;
            }

            $results = $dataset->inspect($work);
            foreach ($results['errors'] as $error) {
                $this->error($error);
            }
            foreach ($results['warnings'] as $warning) {
                $this->warn($warning);
            }
            if ($operation === 'duplicates') {
                $this->line('Cặp trùng chính xác trong kho hiện có: '.count($results['existingDuplicates']));
                if ($results['existingDuplicates']) {
                    $this->table(['Bản ghi đầu', 'Bản ghi trùng'], $results['existingDuplicates']);
                }
            }
            $rows = [];
            foreach ($results['summaries'] as $slug => $row) {
                $rows[] = [$slug, ...array_values($row)];
            }
            $this->table(['Tác phẩm', 'Mới', 'Cập nhật', 'Bỏ qua', 'Lỗi', 'Trùng'], $rows);
            if ($results['errors'] || ($results['warnings'] && $operation === 'seed')) {
                return self::FAILURE;
            }
            if ($operation === 'seed' && ! $this->option('dry-run')) {
                if (! app()->environment('local', 'testing', 'staging')) {
                    $this->error('Chỉ nhập ở môi trường local, testing hoặc staging.');

                    return self::FAILURE;
                }
                $this->info('Đã thêm '.$dataset->import($results['ready']).' câu văn.');
            }

            return self::SUCCESS;
        } catch (JsonException|RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
