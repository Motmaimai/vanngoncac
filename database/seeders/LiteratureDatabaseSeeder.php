<?php

namespace Database\Seeders;

use App\Services\Literature\Dataset;
use Illuminate\Database\Seeder;

class LiteratureDatabaseSeeder extends Seeder
{
    public function run(Dataset $dataset): void
    {
        $dataset->import();
    }
}
