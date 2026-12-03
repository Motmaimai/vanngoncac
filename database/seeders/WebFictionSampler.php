<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Character;
use App\Models\Quote;
use App\Models\Topic;
use App\Models\Work;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WebFictionSampler extends Seeder
{
    private const WORKS = [
        'kiem-lai' => [
            'title' => 'Kiếm Lai',
            'author' => ['phong-hoa-hi-chu-hau', 'Phong Hỏa Hí Chư Hầu'],
            'characters' => ['tran-binh-an' => 'Trần Bình An', 'ninh-dieu' => 'Ninh Diêu'],
            'description' => 'Tiểu thuyết tiên hiệp theo chân Trần Bình An, một thiếu niên lớn lên ở trấn nhỏ rồi bước vào hành trình tu hành.',
            'topic' => ['kiem-dao', 'Kiếm đạo'],
        ],
        'van-co-chi-ton' => [
            'title' => 'Vạn Cổ Chí Tôn',
            'author' => ['thai-nhat-sinh-thuy', 'Thái Nhất Sinh Thủy'],
            'characters' => ['ly-van-tieu' => 'Lý Vân Tiêu'],
            'description' => 'Tiểu thuyết huyền huyễn kể về võ đế Cổ Phi Dương tái sinh dưới thân phận Lý Vân Tiêu.',
            'topic' => ['vo-dao', 'Võ đạo'],
        ],
        'co-chan-nhan' => [
            'title' => 'Cổ Chân Nhân',
            'author' => ['co-chan-nhan', 'Cổ Chân Nhân'],
            'characters' => ['phuong-nguyen' => 'Phương Nguyên'],
            'description' => 'Tiểu thuyết huyền huyễn theo chân Phương Nguyên, người quay về quá khứ trong một thế giới tu luyện bằng cổ.',
            'topic' => ['lua-chon-va-he-qua', 'Lựa chọn và hệ quả'],
        ],
    ];

    public function run(): void
    {
        $samples = require __DIR__.'/data/web-fiction-samples.php';
        $publishedAt = now();

        DB::transaction(function () use ($samples, $publishedAt): void {
            $reflection = Topic::firstOrCreate(['slug' => 'nhan-sinh'], ['name' => 'Nhân sinh']);

            foreach (self::WORKS as $workSlug => $metadata) {
                [$authorSlug, $authorName] = $metadata['author'];
                $author = Author::firstOrCreate(['slug' => $authorSlug], ['name' => $authorName]);
                $work = Work::firstOrCreate(['slug' => $workSlug], [
                    'name' => $metadata['title'],
                    'description' => $metadata['description'],
                    'author_id' => $author->id,
                ]);

                $characters = [];
                foreach ($metadata['characters'] as $slug => $name) {
                    $characters[] = Character::firstOrCreate(
                        ['slug' => $slug],
                        ['name' => $name, 'work_id' => $work->id],
                    );
                }

                [$topicSlug, $topicName] = $metadata['topic'];
                $topic = Topic::firstOrCreate(['slug' => $topicSlug], ['name' => $topicName]);
                $lines = preg_split('/\R/u', trim($samples[$workSlug]), -1, PREG_SPLIT_NO_EMPTY);

                foreach ($lines as $index => $content) {
                    $quote = Quote::firstOrCreate(['slug' => sprintf('mau-%s-%02d', $workSlug, $index + 1)], [
                        'content' => $content,
                        'work_id' => $work->id,
                        'author_id' => $author->id,
                        'character_id' => $characters[$index % count($characters)]->id,
                        'verification_status' => Quote::DEMO_STATUS,
                        'verification_note' => 'Câu viết cho dữ liệu mẫu từ chủ đề của tác phẩm. Các tên liên kết dùng để tham chiếu và tra cứu.',
                        'publication_status' => 'published',
                        'published_at' => $publishedAt->copy()->subDays(intdiv($index, 3)),
                    ]);

                    if ($quote->wasRecentlyCreated) {
                        $quote->topics()->attach([$reflection->id, $topic->id]);
                    }
                }
            }
        });
    }
}
