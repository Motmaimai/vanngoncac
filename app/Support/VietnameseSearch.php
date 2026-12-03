<?php

namespace App\Support;

use Illuminate\Support\Str;

class VietnameseSearch
{
    public static function normalize(string $value): string
    {
        return Str::lower(Str::ascii(strtr($value, ['đ' => 'd', 'Đ' => 'D']), 'vi'));
    }
}
