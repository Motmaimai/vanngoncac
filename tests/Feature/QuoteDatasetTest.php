<?php

namespace Tests\Feature;

use App\Models\Quote;
use App\Services\Literature\QuoteDataset;
use App\Services\Literature\RandomReading;
use Database\Seeders\KieuSampler;
use Database\Seeders\LiteratureDatabaseSeeder;
use Database\Seeders\QuoteSeeder;
use Database\Seeders\WebFictionSampler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class QuoteDatasetTest extends TestCase
{
    use RefreshDatabase;

    public function test_validated_import_is_idempotent_and_preserves_editorial_attribution(): void
    {
        $this->withoutVite();
        $this->seed([LiteratureDatabaseSeeder::class, WebFictionSampler::class, KieuSampler::class]);
        $this->artisan('literature:quotes', ['operation' => 'seed', '--all' => true, '--dry-run' => true])->assertSuccessful();
        $this->assertDatabaseCount('quotes', 152);

        $this->seed(QuoteSeeder::class);
        $quote = Quote::whereSlug('kiem-lai-cam-ngo-01')->firstOrFail();
        $quote->update(['commentary' => 'Ghi chú được biên tập lại.']);
        $this->seed(QuoteSeeder::class);
        $this->assertDatabaseCount('quotes', 185);
        $this->assertSame('Ghi chú được biên tập lại.', $quote->fresh()->commentary);
        $this->assertNull($quote->author_id);
        $this->assertNull($quote->character_id);
        $this->assertTrue($quote->topics()->exists());
        $this->assertSame(35, app(RandomReading::class)->eligible()->count());
        $this->get('/van-phong/kiem-lai-cam-ngo-01')->assertOk()->assertSeeText('Cảm ngộ biên tập · Kiếm Lai');
    }

    public function test_validator_rejects_unsupported_content_and_duplicates_before_import(): void
    {
        $this->seed([LiteratureDatabaseSeeder::class, WebFictionSampler::class]);
        $disk = Storage::fake('local');
        $original = app(QuoteDataset::class);
        $fixture = new QuoteDataset($disk->path(''));
        foreach (['manifest.json', 'sources.json'] as $file) {
            $disk->put($file, json_encode($original->read($file), JSON_THROW_ON_ERROR));
        }
        $valid = $original->read('quotes/kiem-lai.json')[0];
        $disk->put('quotes/kiem-lai.json', json_encode([
            $valid,
            ['stable_key' => 'kiem-lai-duplicate'] + $valid,
            ['stable_key' => 'kiem-lai-bad-rights', 'content_type' => 'public_domain_quotation', 'chapter' => 'Chương chưa đối chiếu'] + $valid,
            ['stable_key' => 'kiem-lai-bad-topic', 'topic_slugs' => ['khong-ton-tai']] + $valid,
            ['stable_key' => 'kiem-lai-bad-character', 'character_slug' => 'phuong-nguyen'] + $valid,
        ], JSON_THROW_ON_ERROR));

        $report = $fixture->inspect('kiem-lai');
        $this->assertSame(4, $report['summaries']['kiem-lai']['errors']);
        $this->assertSame(1, $report['summaries']['kiem-lai']['duplicates']);
        $this->assertDatabaseCount('quotes', 150);

        $disk->put('quotes/kiem-lai.json', '{invalid');
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('quotes/kiem-lai.json');
        $fixture->inspect('kiem-lai');
    }
}
