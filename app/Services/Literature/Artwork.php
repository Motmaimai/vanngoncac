<?php

namespace App\Services\Literature;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

final class Artwork
{
    public const MOTIFS = [
        'river' => ['Bến sông', 'pavilion.webp', 'river.webp'],
        'mist' => ['Sương núi', 'mists.webp', 'river.webp'],
        'pine' => ['Tùng đá', 'pines.webp', 'river.webp'],
        'plum' => ['Cành mai', 'plum.webp', 'plum-reader.webp'],
    ];

    public const FIELDS = [
        'tac-gia' => 'portrait_path',
        'nhan-vat' => 'portrait_path',
        'tac-pham' => 'cover_path',
        'chu-de' => 'thumbnail_path',
    ];

    public static function url(Model $record, string $section, string $slot = 'primary'): ?string
    {
        $upload = self::uploadedUrl($record, $section, $slot);
        $motif = self::MOTIFS[$record->artwork_key] ?? null;

        return $upload ?? ($motif ? asset('art/home/'.$motif[$slot === 'banner' ? 2 : 1]) : null);
    }

    public static function uploadedUrl(Model $record, string $section, string $slot = 'primary'): ?string
    {
        $field = $slot === 'banner' ? 'banner_path' : self::FIELDS[$section];
        $path = $record->getAttribute($field);
        if ($record->catalog_status !== 'draft' && $path && Storage::disk('local')->exists($path)) {
            if ($slot === 'primary' && in_array($section, ['tac-gia', 'nhan-vat'], true)) {
                return route('catalog.portrait', [$section, $record->slug]);
            }
            if ($slot === 'primary' && $section === 'tac-pham') {
                return route('catalog.cover', $record->slug);
            }
            return route('catalog.media', [$section, $record->slug, $slot]);
        }
        return null;
    }
}
