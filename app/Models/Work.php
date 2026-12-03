<?php

namespace App\Models;

use App\Models\Concerns\IndexesSearchText;
use App\Models\Concerns\HasLiteratureMetadata;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Work extends Model
{
    use HasLiteratureMetadata, IndexesSearchText;

    protected $fillable = ['name', 'slug', 'description', 'author_id', 'cover_path'];

    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function characters(): HasMany
    {
        return $this->hasMany(Character::class);
    }
}
