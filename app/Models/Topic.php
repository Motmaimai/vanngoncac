<?php

namespace App\Models;

use App\Models\Concerns\IndexesSearchText;
use App\Models\Concerns\HasLiteratureMetadata;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Topic extends Model
{
    use HasLiteratureMetadata, IndexesSearchText;

    protected $fillable = ['name', 'slug', 'description', 'thumbnail_path'];

    public function works(): BelongsToMany
    {
        return $this->belongsToMany(Work::class);
    }

    public function quotes(): BelongsToMany
    {
        return $this->belongsToMany(Quote::class);
    }
}
