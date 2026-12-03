<?php

namespace App\Models;

use App\Models\Concerns\IndexesSearchText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
{
    use IndexesSearchText;

    public const DEMO_STATUS = 'demo';

    public const TYPES = ['prose' => 'Văn xuôi', 'poetry' => 'Thơ', 'aphorism' => 'Danh ngôn', 'reflection' => 'Cảm ngộ'];

    public const STATUSES = [
        'unverified' => 'Chưa xác minh',
        'verified' => 'Đã đối chiếu nguồn',
        'adapted' => 'Phỏng theo',
        'original' => 'Sáng tác nguyên bản',
        self::DEMO_STATUS => 'Sáng tác mẫu',
    ];

    protected $fillable = [
        'slug', 'content', 'author_id', 'work_id', 'character_id', 'source_url',
        'chapter_reference', 'verification_status', 'verification_note', 'commentary',
        'publication_status', 'published_at', 'literary_type', 'is_featured',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'is_featured' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('publication_status', 'published')->where('published_at', '<=', now());
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(QuoteImage::class);
    }

    public function attribution(): ?string
    {
        if ($this->verification_status === self::DEMO_STATUS) {
            return $this->work ? 'Cảm hứng từ '.$this->work->name : null;
        }

        if ($this->isEditorialReflection()) {
            return $this->work ? 'Cảm ngộ biên tập · '.$this->work->name : 'Cảm ngộ biên tập';
        }

        $parts = array_filter([$this->character?->name, $this->author?->name, $this->work?->name]);

        return $parts ? implode(' · ', $parts) : null;
    }

    public function isEditorialReflection(): bool
    {
        return $this->verification_status === 'original' && $this->literary_type === 'reflection'
            && $this->author_id === null && $this->character_id === null;
    }
}
