<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteImage extends Model
{
    protected $fillable = ['quote_id', 'path', 'alt', 'rights'];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }
}
