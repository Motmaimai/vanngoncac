<?php

use App\Support\VietnameseSearch;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const FIELDS = [
        'quotes' => 'content',
        'authors' => 'name',
        'works' => 'name',
        'characters' => 'name',
        'topics' => 'name',
    ];

    public function up(): void
    {
        foreach (self::FIELDS as $table => $field) {
            Schema::table($table, fn (Blueprint $schema) => $schema->text('search_text')->nullable());

            foreach (DB::table($table)->select('id', $field)->lazyById(500) as $row) {
                DB::table($table)->where('id', $row->id)
                    ->update(['search_text' => VietnameseSearch::normalize($row->$field)]);
            }
        }
    }

    public function down(): void
    {
        foreach (self::FIELDS as $table => $_) {
            Schema::table($table, fn (Blueprint $schema) => $schema->dropColumn('search_text'));
        }
    }
};
