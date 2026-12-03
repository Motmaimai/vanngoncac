<?php

namespace Tests\Feature;

use App\Models\Quote;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebFictionSamplerTest extends TestCase
{
    use RefreshDatabase;

    public function test_samples_are_distinct_publishable_and_explicitly_labeled(): void
    {
        $this->withoutVite();
        $this->seed();
        $first = Quote::whereSlug('mau-kiem-lai-01')->firstOrFail();
        $first->update(['commentary' => 'Ghi chú do biên tập viên lưu.']);
        $this->seed();

        foreach (['kiem-lai', 'van-co-chi-ton', 'co-chan-nhan'] as $slug) {
            $work = Work::whereSlug($slug)->firstOrFail();
            $this->assertSame(50, $work->quotes()->published()->where('verification_status', Quote::DEMO_STATUS)->count());
        }

        $this->assertSame(150, Quote::query()->distinct()->count('content'));
        $this->assertSame('Ghi chú do biên tập viên lưu.', $first->fresh()->commentary);
        $this->get('/van-phong?work=kiem-lai&status=demo&q=tran+binh+an')->assertOk()
            ->assertSee('Sáng tác mẫu')->assertSee('Cảm hứng từ Kiếm Lai');
        $this->get('/van-phong/mau-kiem-lai-01')->assertOk()
            ->assertSee('Tác phẩm, tác giả và nhân vật tham chiếu')->assertSee('Thông tin câu mẫu');
    }
}
