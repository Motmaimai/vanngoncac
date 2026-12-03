<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\CreateAuthor;
use App\Filament\Resources\Pages\CreateCharacter;
use App\Filament\Resources\Pages\CreateQuote;
use App\Filament\Resources\Pages\EditQuote;
use App\Models\Author;
use App\Models\Character;
use App\Models\Quote;
use App\Models\QuoteImage;
use App\Models\SiteSetting;
use App\Models\Topic;
use App\Models\User;
use App\Models\Work;
use App\Services\Library;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class LibraryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function quote(string $slug, array $attributes = []): Quote
    {
        return Quote::create($attributes + [
            'slug' => $slug, 'content' => 'Một vần thơ xưa.', 'verification_status' => 'unverified',
            'publication_status' => 'published', 'published_at' => now(),
        ]);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        return $user;
    }

    public function test_only_published_quotes_appear_in_public_pages_and_sitemap(): void
    {
        $this->quote('visible');
        $this->quote('draft', ['publication_status' => 'draft']);
        $this->quote('future', ['published_at' => now()->addDay()]);
        $draftTopic = Topic::create(['name' => 'Chủ đề chưa hiện', 'slug' => 'hidden']);
        $draftTopic->quotes()->attach(Quote::where('slug', 'draft')->firstOrFail());

        $this->get('/')->assertOk()->assertSee('Một vần thơ xưa.');
        $this->get('/van-phong')->assertOk()->assertSee('1 câu văn');
        $this->get('/van-phong/visible')->assertOk()->assertSee('CreativeWork')->assertSee('BreadcrumbList');
        $this->get('/van-phong/draft')->assertNotFound();
        $this->get('/van-phong/future')->assertNotFound();
        $this->get('/chu-de/hidden')->assertNotFound();
        $sitemap = $this->get('/sitemap.xml')->assertOk()->streamedContent();
        $this->assertStringContainsString('/van-phong/visible', $sitemap);
        $this->assertStringNotContainsString('/van-phong/draft', $sitemap);
        $this->assertStringNotContainsString('/van-phong/future', $sitemap);
        $this->assertStringNotContainsString('/chu-de/hidden', $sitemap);
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: ');
    }

    public function test_quote_detail_displays_the_full_text_and_source_information(): void
    {
        $content = str_repeat('Một vần thơ xưa vẫn còn vang vọng. ', 12).'Đây là câu cuối.';
        $source = 'https://example.test/an-ban?chuong=2&trang=16';
        $this->quote('full-text', [
            'content' => $content,
            'source_url' => $source,
            'chapter_reference' => 'Chương hai, trang 16',
            'verification_note' => 'Đối chiếu với bản in.',
            'commentary' => 'Cảm ngộ của người đọc.',
        ]);

        $this->get('/van-phong')->assertOk()->assertDontSee('Đây là câu cuối.');
        $this->get('/van-phong/full-text')->assertOk()
            ->assertSee('id="quote-content">'.e($content).'</blockquote>', false)
            ->assertSee('href="'.e($source).'"', false)
            ->assertSeeText($source)
            ->assertSeeText('Chương hai, trang 16')
            ->assertSeeText('Đối chiếu với bản in.')
            ->assertSeeText('Cảm ngộ của người đọc.');
    }

    public function test_search_combines_literal_keywords_status_and_topic(): void
    {
        $topic = Topic::create(['name' => 'Đọc sách', 'slug' => 'doc-sach']);
        $topic->quotes()->attach($this->quote('matching', ['content' => 'Tìm 100% câu thơ.', 'verification_status' => 'original']));
        $topic->quotes()->attach($this->quote('wrong-status', ['content' => '100% văn bản khác.']));
        $this->quote('wrong-topic', ['content' => '100% ở chủ đề khác.', 'verification_status' => 'original']);

        $response = $this->get('/van-phong?'.http_build_query(['q' => '100%', 'status' => 'original', 'topics' => 'doc-sach']));
        $response->assertOk()->assertSee('Tìm 100% câu thơ.')->assertSee('noindex,follow')->assertDontSee('100% văn bản khác.')->assertDontSee('100% ở chủ đề khác.');
        $this->get('/van-phong?q=%25%25')->assertOk()->assertSee('Không tìm thấy câu văn phù hợp.');
        $this->get('/van-phong?status=invalid')->assertRedirect('/van-phong');
        $this->get('/chu-de/doc-sach')->assertOk()->assertSee('Tìm 100% câu thơ.');
    }

    public function test_daily_quote_stays_the_same_after_another_publication(): void
    {
        $quote = $this->quote('first');
        $this->assertSame($quote->id, app(Library::class)->daily()->id);
        $this->quote('another');
        $this->assertSame($quote->id, app(Library::class)->daily()->id);
    }

    public function test_homepage_uses_published_counts_and_only_shows_populated_philosophies(): void
    {
        $work = Work::create(['name' => 'Tác phẩm kiểm thử', 'slug' => 'featured-work']);
        $visible = $this->quote('public-entry', ['work_id' => $work->id]);
        $draft = $this->quote('draft-entry', ['work_id' => $work->id, 'publication_status' => 'draft']);
        $topic = Topic::create(['name' => 'Đạo gia', 'slug' => 'dao-gia']);
        $topic->quotes()->attach($draft);

        $this->get('/')->assertOk()->assertSeeText($work->name)->assertSeeText('1 câu văn')
            ->assertDontSeeText('Tam giáo – Ba dòng tư tưởng');

        $topic->quotes()->attach($visible);
        $this->get('/')->assertOk()->assertSeeText('Tam giáo – Ba dòng tư tưởng')->assertSee('/chu-de/dao-gia');
    }

    public function test_configured_home_art_and_public_work_covers_are_served(): void
    {
        Storage::fake('local');
        $heroPath = Storage::disk('local')->putFile('homepage', UploadedFile::fake()->image('hero.jpg'));
        $coverPath = Storage::disk('local')->putFile('covers', UploadedFile::fake()->image('cover.jpg'));
        SiteSetting::current()->update([
            'hero_path' => $heroPath,
            'hero_destination' => '/tac-pham',
        ]);
        $work = Work::create(['slug' => 'covered-work', 'name' => 'Tác phẩm có bìa', 'cover_path' => $coverPath]);

        $this->get(route('home.artwork', 'desktop'))->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get(route('home.artwork', 'mobile'))->assertNotFound();
        $this->get(route('catalog.cover', $work->slug))->assertNotFound();
        $this->quote('public-cover', ['work_id' => $work->id]);
        $this->get(route('catalog.cover', $work->slug))->assertOk();
        $this->get('/')->assertOk()->assertSee(route('home.artwork', 'desktop'))
            ->assertSee(route('catalog.cover', $work->slug))
            ->assertSee('href="/tac-pham">Bước vào thư các', false);
    }

    public function test_archive_filters_classification_and_sorts_without_losing_pagination(): void
    {
        for ($number = 1; $number <= 13; $number++) {
            $this->quote('poetry-'.$number, [
                'content' => 'Tứ thơ '.$number.'.',
                'literary_type' => 'poetry',
                'published_at' => now()->subDays(14 - $number),
                'is_featured' => $number === 1,
            ]);
        }
        $this->quote('unclassified', ['content' => 'Chưa phân loại.']);
        $this->get('/van-phong?type=poetry&sort=oldest')->assertOk()
            ->assertSeeInOrder(['Tứ thơ 1.', 'Tứ thơ 2.'])
            ->assertSee('literary-card-featured')
            ->assertSee('13 câu văn')
            ->assertDontSee('Chưa phân loại.')
            ->assertSee('type=poetry&amp;sort=oldest&amp;page=2', false);
        $this->get('/van-phong?type=poetry&sort=oldest&page=2')->assertOk()->assertSee('Tứ thơ 13.');
        $this->get('/van-phong?type=poetry&page=999')->assertNotFound();
    }

    public function test_related_groups_deduplicate_and_navigation_prefers_the_same_work(): void
    {
        $work = Work::create(['name' => 'Tác phẩm liền mạch', 'slug' => 'linked-work']);
        $character = Character::create(['name' => 'Nhân vật kiểm thử', 'slug' => 'linked-character']);
        $topic = Topic::create(['name' => 'Chủ đề liên quan', 'slug' => 'linked-topic']);
        $current = $this->quote('current', ['work_id' => $work->id, 'character_id' => $character->id, 'published_at' => now()->subDays(2)]);
        $previous = $this->quote('previous', ['work_id' => $work->id, 'character_id' => $character->id, 'published_at' => now()->subDays(4)]);
        $next = $this->quote('next', ['work_id' => $work->id, 'published_at' => now()->subDay()]);
        $this->quote('closer-unrelated', ['published_at' => now()->subDays(3)]);
        $this->quote('hidden-next', ['work_id' => $work->id, 'character_id' => $character->id, 'publication_status' => 'draft']);
        $topic->quotes()->attach([$current->id, $previous->id, $next->id]);

        $response = $this->get('/van-phong/current')->assertOk();
        $this->assertSame(['previous', 'next'], $response->viewData('relatedGroups')->flatten(1)->pluck('quote.slug')->all());
        $this->assertSame($previous->id, $response->viewData('neighbors')['before']->id);
        $this->assertSame($next->id, $response->viewData('neighbors')['after']->id);
    }

    public function test_search_normalizes_vietnamese_diacritics_and_d_with_stroke(): void
    {
        $topic = Topic::create(['name' => 'Đọc sách', 'slug' => 'doc-sach']);
        $topic->quotes()->attach($this->quote('vietnamese', ['content' => 'Đau đớn từ câu chữ.']));

        foreach (['dau don', 'Đau đớn', 'DOC SACH'] as $term) {
            $this->get('/van-phong?'.http_build_query(['q' => $term]))
                ->assertOk()->assertSee('Đau đớn từ câu chữ.');
        }
    }

    public function test_preview_and_panel_require_an_admin(): void
    {
        $quote = $this->quote('draft', ['publication_status' => 'draft']);
        $this->get('/admin/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get(route('quotes.preview', $quote))->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->get(route('quotes.preview', $quote))->assertForbidden();
        $this->actingAs($this->admin())->get(route('quotes.preview', $quote))->assertOk()->assertSee('Bản xem trước');
        foreach (['quotes', 'authors', 'characters', 'works', 'topics', 'site-settings'] as $resource) {
            $this->get('/admin/'.$resource)->assertOk();
        }
        $this->get('/admin/quote-images')->assertNotFound();
        foreach (['quotes', 'authors', 'characters', 'works', 'topics'] as $resource) {
            $this->get('/admin/'.$resource)->assertSee('/admin/'.$resource.'/create');
            $this->get('/admin/'.$resource.'/create')->assertOk();
        }
        $profiles = ['name' => 'Hồ sơ kiểm thử', 'slug' => 'profile-edit'];
        foreach ([
            'quotes' => $quote,
            'authors' => Author::create($profiles),
            'characters' => Character::create($profiles),
            'works' => Work::create($profiles),
            'topics' => Topic::create($profiles),
            'site-settings' => SiteSetting::current(),
        ] as $resource => $record) {
            $index = '/admin/'.$resource;
            $edit = $index.'/'.$record->getRouteKey().'/edit';
            $this->get($index)->assertOk()->assertSee('fi-width-full')->assertSee($edit);
            $this->get($edit)->assertOk();
        }
        $this->get('/admin/site-settings')->assertDontSee('/admin/site-settings/create');
    }

    public function test_quote_editor_requires_evidence_and_can_publish(): void
    {
        $this->actingAs($this->admin());
        $fields = [
            'slug' => 'edited', 'content' => 'Câu văn kiểm thử.', 'verification_status' => 'verified',
            'publication_status' => 'published',
        ];
        Livewire::test(CreateQuote::class)
            ->fillForm($fields)
            ->call('create')
            ->assertHasFormErrors(['chapter_reference' => 'required', 'verification_note' => 'required']);
        Livewire::test(CreateQuote::class)
            ->fillForm($fields + ['chapter_reference' => 'Ấn bản kiểm thử, trang 1', 'verification_note' => 'Ghi chú kiểm thử.'])
            ->call('create')
            ->assertHasNoFormErrors();
        $quote = Quote::published()->where('slug', 'edited')->firstOrFail();
        Livewire::test(EditQuote::class, ['record' => $quote->getRouteKey()])
            ->fillForm(['commentary' => 'Cảm ngộ mới.'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertSame('Cảm ngộ mới.', $quote->fresh()->commentary);
    }

    public function test_portrait_upload_and_catalog_publication(): void
    {
        Storage::fake('local');
        $this->actingAs($this->admin());

        Livewire::test(CreateAuthor::class)
            ->fillForm(['name' => 'Tác giả kiểm thử', 'slug' => 'author-test', 'portrait_path' => UploadedFile::fake()->create('bad.pdf', 16, 'application/pdf')])
            ->call('create')->assertHasFormErrors(['portrait_path']);

        foreach ([
            [CreateAuthor::class, Author::class, 'tac-gia', 'author_id'],
            [CreateCharacter::class, Character::class, 'nhan-vat', 'character_id'],
        ] as [$page, $model, $section, $association]) {
            Livewire::test($page)
                ->fillForm(['name' => 'Hồ sơ kiểm thử', 'slug' => 'profile-test', 'portrait_path' => UploadedFile::fake()->image('portrait.png', 90, 120)])
                ->call('create')->assertHasNoFormErrors();

            $profile = $model::whereSlug('profile-test')->firstOrFail();
            Storage::disk('local')->assertExists($profile->portrait_path);
            $url = route('catalog.portrait', [$section, $profile->slug]);
            $this->get($url)->assertNotFound();
            $this->quote('portrait-'.$section, [$association => $profile->id]);
            $this->get(route('catalog', [$section, $profile->slug]))->assertOk()->assertSee($url);
            $this->get($url)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        }
    }

    public function test_existing_quote_images_remain_private_for_drafts(): void
    {
        Storage::fake('local');
        $quote = $this->quote('illustrated', ['publication_status' => 'draft']);
        $this->actingAs($this->admin());
        $path = Storage::disk('local')->putFile('quote-images', UploadedFile::fake()->image('good.png', 90, 160));
        $image = QuoteImage::create([
            'quote_id' => $quote->id, 'path' => $path, 'alt' => 'Minh họa', 'rights' => 'Nội dung kiểm thử',
        ]);
        Storage::disk('local')->assertExists($image->path);
        $url = route('quotes.image', $image);
        $this->get($url)->assertOk();
        $this->actingAs(User::factory()->create())->get($url)->assertNotFound();
        $quote->update(['publication_status' => 'published']);
        $this->get($url)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
