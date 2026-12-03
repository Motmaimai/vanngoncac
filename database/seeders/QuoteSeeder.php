<?php

namespace Database\Seeders;

use App\Services\Literature\QuoteDataset;
use Illuminate\Database\Seeder;
use RuntimeException;

class QuoteSeeder extends Seeder
{
    public function run(QuoteDataset $dataset): void
    {
        if (! app()->environment('local', 'testing', 'staging')) {
            throw new RuntimeException('Chỉ nhập ở môi trường local, testing hoặc staging.');
        }
        $results = $dataset->inspect(null);
        if ($results['errors'] || $results['warnings']) {
            throw new RuntimeException(implode(PHP_EOL, [...$results['errors'], ...$results['warnings']]));
        }

        $dataset->import($results['ready']);
    }
}
