<?php

namespace App\Models;

use App\Models\Concerns\IndexesSearchText;
use App\Models\Concerns\HasLiteratureMetadata;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Author extends Model
{
    use HasLiteratureMetadata, IndexesSearchText;

    protected $fillable = ['name', 'slug', 'description', 'portrait_path'];

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function works(): HasMany
    {
        return $this->hasMany(Work::class);
    }
}
