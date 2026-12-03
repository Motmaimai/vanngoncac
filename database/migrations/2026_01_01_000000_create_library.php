<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->boolean('is_admin')->default(false));

        foreach (['authors', 'works', 'characters', 'topics'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                if ($name === 'works') {
                    $table->foreignId('author_id')->nullable()->constrained()->nullOnDelete();
                }
                if ($name === 'characters') {
                    $table->foreignId('work_id')->nullable()->constrained()->nullOnDelete();
                }
                $table->timestamps();
            });
        }

        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->text('content');
            foreach (['author', 'work', 'character'] as $relation) {
                $table->foreignId($relation.'_id')->nullable()->constrained()->nullOnDelete();
            }
            $table->string('source_url', 2048)->nullable();
            $table->string('chapter_reference')->nullable();
            $table->string('verification_status')->default('unverified')->index();
            $table->text('verification_note')->nullable();
            $table->text('commentary')->nullable();
            $table->string('publication_status')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->index(['publication_status', 'published_at', 'id']);
            $table->timestamps();
        });
        Schema::create('quote_topic', function (Blueprint $table) {
            $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->primary(['quote_id', 'topic_id']);
        });
        Schema::create('quote_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained();
            $table->string('path')->unique();
            $table->string('alt');
            $table->string('rights');
            $table->timestamps();
        });
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('slogan');
            $table->text('intro');
            $table->string('seo_description');
            $table->timestamps();
        });
        DB::table('site_settings')->insert([
            'id' => 1,
            'brand' => 'Vạn Ngôn Các',
            'slogan' => 'Lưu vạn lời hay, ngẫm một đời người.',
            'intro' => 'Một thư các nhỏ dành cho những câu văn đáng nhớ, những trang sách muốn đọc lại và những điều còn đọng sau khi gấp sách.',
            'seo_description' => 'Thư viện câu văn, danh ngôn, triết lý và cảm ngộ nhân sinh.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        foreach (['site_settings', 'quote_images', 'quote_topic', 'quotes', 'topics', 'characters', 'works', 'authors'] as $name) {
            Schema::dropIfExists($name);
        }
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
