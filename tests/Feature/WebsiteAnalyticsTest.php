<?php

namespace Tests\Feature;

use App\Models\Quote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WebsiteAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_public_views_are_aggregated_and_access_to_the_report_is_restricted(): void
    {
        $this->withoutVite();
        $quote = Quote::create([
            'slug' => 'analytics-example',
            'content' => 'Câu văn kiểm thử thống kê.',
            'verification_status' => 'unverified',
            'publication_status' => 'published',
            'published_at' => now(),
        ]);
        $url = route('quotes.show', $quote->slug);

        $this->get($url)->assertOk();
        $this->get($url.'?utm_source=private-example')->assertOk();
        $this->get('/van-phong?q=private-example')->assertOk();
        $this->get($url, ['Sec-GPC' => '1'])->assertOk();
        $this->get($url, ['DNT' => '1'])->assertOk();
        $this->get($url, ['User-Agent' => 'Googlebot'])->assertOk();
        $this->get($url, ['Sec-Purpose' => 'prefetch'])->assertOk();
        $this->head($url)->assertOk();
        $this->get('/van-phong/khong-ton-tai')->assertNotFound();

        $report = '/admin/phan-tich-website';
        $this->get($report)->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get($report)->assertForbidden();
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin)->get($url)->assertOk();
        $this->get($report.'?period=7')->assertOk()
            ->assertSeeText('Nội dung được xem nhiều nhất')
            ->assertSeeText($quote->content)
            ->assertSeeText('2 lượt')
            ->assertDontSeeText('private-example');

        $this->assertDatabaseCount('website_metrics', 2);
        $this->assertDatabaseHas('website_metrics', ['day' => today()->toDateString(), 'kind' => 'quote', 'slug' => $quote->slug, 'views' => 2]);
        $this->assertDatabaseHas('website_metrics', ['kind' => 'search', 'slug' => '', 'views' => 1]);

        DB::table('website_metrics')->insert(['day' => today()->subDays(10)->toDateString(), 'kind' => 'quote', 'slug' => $quote->slug, 'views' => 5]);
        $this->get($report.'?period=7')->assertOk()->assertDontSeeText('7 lượt');
        $this->get($report.'?period=30')->assertOk()->assertSeeText('7 lượt');
        $this->get($report.'?kind=tac-pham')->assertOk()->assertSeeText('Chưa có dữ liệu cho loại nội dung này.');
    }
}
