<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('works', fn (Blueprint $table) => $table->string('cover_path')->nullable());
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('hero_path')->nullable();
            $table->string('hero_mobile_path')->nullable();
            $table->string('hero_destination', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', fn (Blueprint $table) => $table->dropColumn(['hero_path', 'hero_mobile_path', 'hero_destination']));
        Schema::table('works', fn (Blueprint $table) => $table->dropColumn('cover_path'));
    }
};
