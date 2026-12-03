<?php

namespace App\Console\Commands;

use App\Services\Literature\Dataset;
use Illuminate\Console\Command;

class ImportLiterature extends Command
{
    protected $signature = 'literature:import {--dry-run} {--fill-missing : Bổ sung metadata còn null trên hồ sơ đã có} {--force : Xác nhận ghi vào môi trường production}';

    protected $description = 'Kiểm tra hoặc nhập bộ hồ sơ văn học ngoại tuyến';

    public function handle(Dataset $dataset): int
    {
        $checked = $dataset->validate();
        if ($checked['errors']) {
            foreach ($checked['errors'] as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        if ($this->option('dry-run')) {
            $rows = [];
            foreach ($checked['records'] as $kind => $records) {
                $rows[] = [$kind, count($records)];
            }
            $this->table(['Nhóm', 'Hồ sơ hợp lệ'], $rows);
            $this->info('PASS · Đã kiểm tra manifest, chưa ghi cơ sở dữ liệu.');
            return self::SUCCESS;
        }
        if (app()->isProduction() && ! $this->option('force')) {
            $this->error('Dùng --force để xác nhận nhập trên môi trường production.');
            return self::FAILURE;
        }

        $rows = [];
        foreach ($dataset->import((bool) $this->option('fill-missing')) as $kind => $counts) {
            $rows[] = [$kind, $counts['created'], $counts['updated'], $counts['skipped']];
        }
        $this->table(['Nhóm', 'Tạo', 'Bổ sung', 'Bỏ qua'], $rows);
        return self::SUCCESS;
    }
}
