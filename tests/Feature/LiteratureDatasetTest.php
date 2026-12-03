<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Character;
use App\Models\Topic;
use App\Models\Work;
use App\Services\Literature\Dataset;
use Database\Seeders\LiteratureDatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiteratureDatasetTest extends TestCase
{
    use RefreshDatabase;

    public function test_offline_import_preserves_existing_editorial_data(): void
    {
        $author = Author::create(['name' => 'Tên do biên tập viên chọn', 'slug' => 'nhi-can', 'description' => 'Tiểu sử đã biên tập.']);
        $this->artisan('literature:import', ['--dry-run' => true])->assertSuccessful();
        $this->assertDatabaseCount('works', 0);

        $this->seed(LiteratureDatabaseSeeder::class);
        $this->seed(LiteratureDatabaseSeeder::class);

        $this->assertDatabaseCount('authors', 10);
        $this->assertDatabaseCount('works', 30);
        $this->assertDatabaseCount('characters', 20);
        $this->assertDatabaseCount('topics', 24);
        $this->assertDatabaseCount('quotes', 0);

        $author->refresh();
        $this->assertNull($author->meta_title);
        $this->assertNull($author->catalog_status);
        $this->artisan('literature:import', ['--fill-missing' => true])->assertSuccessful();
        $author->refresh();
        $this->assertSame('Tên do biên tập viên chọn', $author->name);
        $this->assertSame('Tiểu sử đã biên tập.', $author->description);
        $this->assertNull($author->catalog_status);
        $this->assertNotEmpty($author->meta_title);
        $this->artisan('literature:audit', ['--strict' => true])->assertSuccessful();
    }

    public function test_curated_profiles_render_with_metadata_and_artwork_before_quotes_exist(): void
    {
        $this->seed(LiteratureDatabaseSeeder::class);
        $data = app(Dataset::class)->validate();
        $this->assertSame([], $data['errors']);
        $work = Work::whereSlug('tien-nghich')->firstOrFail();
        $character = Character::whereSlug('vuong-lam')->firstOrFail();
        $this->assertTrue($work->is($character->work));
        $this->assertNotNull($work->author);
        $this->assertGreaterThan(0, $work->topics()->count());
        $this->get('/tac-pham/tien-nghich')->assertOk()->assertSee($work->meta_title)->assertSeeText('仙逆');
        $this->get('/nhan-vat/vuong-lam')->assertOk()->assertSeeText('Vương Lâm');
        $this->get('/chu-de/tu-hanh')->assertOk()->assertSeeText('Tu hành');
        $this->get('/van-phong?q='.rawurlencode('仙逆'))->assertOk()->assertSeeText('Tiên Nghịch');
        $this->get('/tac-pham?q='.rawurlencode('仙逆'))->assertOk()->assertSeeText('1 kết quả')->assertSeeText('Tiên Nghịch');
        $this->get('/nhan-vat?work=tien-nghich')->assertOk()->assertSeeText('1 kết quả')->assertSeeText('Vương Lâm')->assertDontSeeText('Phương Nguyên');
        $this->get('/tac-gia?q='.rawurlencode('Tiên Nghịch'))->assertOk()->assertSeeText('Nhĩ Căn');
        $this->get('/chu-de?group=triet-hoc')->assertOk()->assertSeeText('6 kết quả')->assertSeeText('Nho gia');
        $this->get('/tac-pham?sort=name&page=2')->assertOk()->assertSee('aria-current="page">2', false);

        $work->update(['catalog_status' => 'draft']);
        $this->get('/tac-pham/tien-nghich')->assertNotFound();
    }
}

