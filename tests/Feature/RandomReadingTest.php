<?php

namespace Tests\Feature;

use App\Models\Quote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RandomReadingTest extends TestCase
{
    use RefreshDatabase;

    private function quote(string $slug, array $overrides = []): Quote
    {
        return Quote::create($overrides + [
            'slug' => $slug,
            'content' => "Nội dung {$slug}.\nĐoạn tiếp theo.",
            'verification_status' => 'original',
            'publication_status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function test_guest_sees_empty_and_single_reader_states_without_unapproved_quotes(): void
    {
        $this->withoutVite();
        $this->quote('demo', ['verification_status' => 'demo']);
        $this->quote('unverified', ['verification_status' => 'unverified']);
        $this->quote('draft', ['publication_status' => 'draft']);
        $this->quote('hidden', ['publication_status' => 'hidden']);
        $this->quote('scheduled', ['published_at' => now()->addDay()]);
        $this->quote('blank', ['content' => '   ']);

        $this->get('/gap-mot-cau-van')->assertRedirect('/tuy-duyen');
        $this->get('/tuy-duyen')->assertOk()->assertSeeText('Thư các đang chờ những lời văn mới.')
            ->assertSee('noindex,follow')->assertDontSee('site-header', false);
        $this->getJson('/api/quotes/random')->assertOk()->assertExactJson(['quotes' => [], 'hasNext' => false]);

        $quote = $this->quote('eligible');
        $this->get('/tuy-duyen')->assertOk()->assertViewHas('hasNext', false)
            ->assertViewHas('quote', fn ($item) => $item['content'] === $quote->content);
    }

    public function test_bag_avoids_repeats_across_rounds_and_refreshes_with_reserved_quotes(): void
    {
        $this->withoutVite();
        $this->quote('one');
        $this->quote('two');
        $first = $this->get('/tuy-duyen')->assertOk()->viewData('quote')['id'];
        $batch = $this->getJson('/api/quotes/random?limit=4')->assertOk()->assertJsonCount(1, 'quotes');
        $second = $batch->json('quotes.0.id');
        $this->assertNotSame($first, $second);
        $this->assertSame($second, $this->get('/tuy-duyen')->assertOk()->viewData('quote')['id']);
        $this->assertSame($first, $this->get('/tuy-duyen')->assertOk()->viewData('quote')['id']);

        $pending = $this->getJson('/api/quotes/random')->assertOk()->json('quotes.0.id');
        $this->postJson('/tuy-duyen/su-kien', ['event' => 'next', 'id' => $pending, 'advance' => true])->assertNoContent();
        $this->assertSame($first, $this->get('/tuy-duyen')->assertOk()->viewData('quote')['id']);
    }

    public function test_batches_recheck_visibility_and_only_display_events_count(): void
    {
        $this->withoutVite();
        foreach (range(1, 7) as $number) {
            $this->quote("record-{$number}", ['verification_note' => 'Ghi chú nội bộ']);
        }
        $initial = $this->get('/tuy-duyen')->assertOk()->viewData('quote')['id'];
        $this->getJson('/api/quotes/random?limit=6')->assertUnprocessable();
        $batch = $this->getJson('/api/quotes/random?limit=4')->assertOk()->assertJsonCount(4, 'quotes')
            ->assertDontSee('Ghi chú nội bộ');
        $this->assertSame(['id', 'content', 'attribution', 'source_status'], array_keys($batch->json('quotes.0')));
        $this->assertDatabaseCount('website_metrics', 0);
        $this->postJson('/tuy-duyen/su-kien', ['event' => 'open', 'id' => $initial])->assertNoContent();
        $this->assertDatabaseHas('website_metrics', ['kind' => 'random_quote_viewed', 'slug' => Quote::find($initial)->slug, 'views' => 1]);
        $this->postJson('/tuy-duyen/su-kien', ['event' => 'open', 'id' => $initial], ['Sec-GPC' => '1'])->assertNoContent();
        $this->assertDatabaseHas('website_metrics', ['kind' => 'random_reading_opened', 'views' => 1]);

        $reserved = array_column($batch->json('quotes'), 'id');
        $remaining = Quote::whereNotIn('id', [...$reserved, $initial])->pluck('id');
        Quote::whereKey($remaining->first())->delete();
        Quote::whereKey($remaining->last())->update(['publication_status' => 'draft']);
        $new = $this->getJson('/api/quotes/random')->assertOk()->json('quotes');
        $this->assertEmpty(array_intersect($remaining->all(), array_column($new, 'id')));
    }

    public function test_api_throttles_excessive_requests(): void
    {
        foreach (range(1, 60) as $request) {
            $this->getJson('/api/quotes/random?limit=0')->assertUnprocessable();
        }
        $this->getJson('/api/quotes/random')->assertTooManyRequests();
    }

    public function test_local_fallback_shows_labeled_samples_until_reviewed_content_is_available(): void
    {
        $this->withoutVite();
        $this->app->instance('env', 'local');
        $sample = $this->quote('sample', ['verification_status' => Quote::DEMO_STATUS]);
        $this->quote('draft-sample', ['verification_status' => Quote::DEMO_STATUS, 'publication_status' => 'draft']);

        $this->get('/tuy-duyen')->assertOk()->assertViewHas('quote', fn ($item) => $item['id'] === $sample->id)
            ->assertSeeText('Sáng tác mẫu');

        $reviewed = $this->quote('reviewed');
        $this->get('/tuy-duyen')->assertOk()->assertViewHas('quote', fn ($item) => $item['id'] === $reviewed->id)
            ->assertDontSeeText('Sáng tác mẫu');
    }
}
