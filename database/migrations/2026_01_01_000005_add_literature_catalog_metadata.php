<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['authors', 'works', 'characters', 'topics'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->string('original_name')->nullable();
                $table->string('short_description', 600)->nullable();
                $table->string('meta_title', 80)->nullable();
                $table->string('meta_description', 180)->nullable();
                $table->json('references')->nullable();
                $table->string('artwork_key', 24)->nullable();
                $table->string('banner_path')->nullable();
                $table->string('catalog_status', 16)->nullable()->index();
                $table->unsignedSmallInteger('sort_order')->default(0);
            });
        }
        Schema::table('topics', fn (Blueprint $table) => $table->string('thumbnail_path')->nullable());
        Schema::create('topic_work', function (Blueprint $table) {
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->foreignId('work_id')->constrained()->cascadeOnDelete();
            $table->primary(['topic_id', 'work_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topic_work');
        Schema::table('topics', fn (Blueprint $table) => $table->dropColumn('thumbnail_path'));
        foreach (['authors', 'works', 'characters', 'topics'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropIndex(['catalog_status']);
                $table->dropColumn(['original_name', 'short_description', 'meta_title', 'meta_description', 'references', 'artwork_key', 'banner_path', 'catalog_status', 'sort_order']);
            });
        }
    }
};
