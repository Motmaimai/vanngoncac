<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Character;
use App\Models\Quote;
use App\Models\Topic;
use App\Models\Work;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KieuSampler extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $author = Author::firstOrCreate(['slug' => 'nguyen-du'], ['name' => 'Nguyễn Du']);
            $work = Work::firstOrCreate(['slug' => 'truyen-kieu'], [
                'name' => 'Truyện Kiều',
                'author_id' => $author->id,
                'description' => 'Truyện thơ Nôm của Nguyễn Du, viết bằng thể lục bát.',
            ]);
            $character = Character::firstOrCreate(['slug' => 'thuy-kieu'], [
                'name' => 'Thúy Kiều',
                'work_id' => $work->id,
                'description' => 'Nhân vật trung tâm của Truyện Kiều.',
            ]);
            $humanLife = Topic::firstOrCreate(['slug' => 'nhan-sinh'], ['name' => 'Nhân sinh']);
            $empathy = Topic::firstOrCreate(['slug' => 'long-trac-an'], ['name' => 'Lòng trắc ẩn']);
            $source = 'https://vi.wikisource.org/wiki/Truy%E1%BB%87n_Ki%E1%BB%81u_(b%E1%BA%A3n_Li%E1%BB%85u_V%C4%83n_%C3%90%C6%B0%E1%BB%9Dng_1866)';
            $attribution = [
                'author_id' => $author->id, 'work_id' => $work->id, 'source_url' => $source,
                'verification_status' => 'verified', 'publication_status' => 'published', 'published_at' => now(),
            ];
            $opening = Quote::firstOrCreate(['slug' => 'tram-nam-trong-coi-nguoi-ta'], $attribution + [
                'content' => "Trăm năm trong cõi người ta.\nChữ tài chữ mệnh khéo là ghét nhau.",
                'chapter_reference' => 'Truyện Kiều, bản Liễu Văn Đường 1866, hai câu mở đầu.',
                'verification_note' => 'Văn bản theo cột Chữ Quốc ngữ của bản phiên âm trên Wikisource.',
                'commentary' => 'Hai câu lục bát mở truyện bằng mối giằng co giữa tài năng và số phận.',
            ]);
            $compassion = Quote::firstOrCreate(['slug' => 'dau-don-thay-phan-dan-ba'], $attribution + [
                'content' => 'Đau đớn thay phận đàn bà,',
                'character_id' => $character->id,
                'chapter_reference' => 'Truyện Kiều, bản Liễu Văn Đường 1866, đoạn Kiều viếng mộ Đạm Tiên.',
                'verification_note' => 'Văn bản theo cột Chữ Quốc ngữ, ngay sau lời Vương Quan kể về Đạm Tiên.',
                'commentary' => 'Trước nấm mồ vắng người hương khói, Kiều nhận ra một nỗi đau chung từ câu chuyện của người xa lạ.',
            ]);
            if ($opening->wasRecentlyCreated) {
                $opening->topics()->attach($humanLife);
            }
            if ($compassion->wasRecentlyCreated) {
                $compassion->topics()->attach([$humanLife->id, $empathy->id]);
            }
        });
    }
}
