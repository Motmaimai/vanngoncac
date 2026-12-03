<?php

namespace App\Filament\Resources;

use Filament\Forms\Components\FileUpload;

final class ArtworkField
{
    public static function make(string $field, string $label, string $directory): FileUpload
    {
        return FileUpload::make($field)->label($label)
            ->disk('local')->visibility('private')->directory($directory)
            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(4096)->preventFilePathTampering();
    }
}
