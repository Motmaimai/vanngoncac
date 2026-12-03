<?php

namespace App\Models;

use App\Models\Concerns\IndexesSearchText;
use App\Models\Concerns\HasLiteratureMetadata;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Character extends Model
{
    use HasLiteratureMetadata, IndexesSearchText;

    protected $fillable = ['name', 'slug', 'description', 'work_id', 'portrait_path'];

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }
}
