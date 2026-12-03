<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_metrics', function (Blueprint $table) {
            $table->date('day');
            $table->string('kind', 24);
            $table->string('slug', 255)->default('');
            $table->unsignedBigInteger('views')->default(0);
            $table->primary(['day', 'kind', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_metrics');
    }
};
