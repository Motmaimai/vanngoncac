<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['brand', 'slogan', 'intro', 'seo_description', 'hero_path', 'hero_mobile_path', 'hero_destination'];

    public static function current(): self
    {
        return static::query()->findOrFail(1);
    }
}
