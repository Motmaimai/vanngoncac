<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['authors', 'characters'] as $table) {
            Schema::table($table, fn (Blueprint $schema) => $schema->string('portrait_path')->nullable());
        }
    }

    public function down(): void
    {
        foreach (['authors', 'characters'] as $table) {
            Schema::table($table, fn (Blueprint $schema) => $schema->dropColumn('portrait_path'));
        }
    }
};
