<?php

namespace App\Models\Concerns;

use App\Support\VietnameseSearch;
use Illuminate\Database\Eloquent\Model;

trait IndexesSearchText
{
    protected static function bootIndexesSearchText(): void
    {
        static::saving(function (Model $model): void {
            $model->search_text = VietnameseSearch::normalize($model->content ?? $model->name);
        });
    }
}
