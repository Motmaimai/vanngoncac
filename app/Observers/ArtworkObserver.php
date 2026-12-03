<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ArtworkObserver
{
    public function updated(Model $profile): void
    {
        foreach (['portrait_path', 'cover_path', 'hero_path', 'hero_mobile_path', 'banner_path', 'thumbnail_path'] as $field) {
            if ($profile->wasChanged($field)) {
                $this->removeAfterCommit($profile, $profile->getOriginal($field));
            }
        }
    }

    public function deleted(Model $profile): void
    {
        foreach (['portrait_path', 'cover_path', 'hero_path', 'hero_mobile_path', 'banner_path', 'thumbnail_path'] as $field) {
            $this->removeAfterCommit($profile, $profile->getAttributes()[$field] ?? null);
        }
    }

    private function removeAfterCommit(Model $profile, ?string $path): void
    {
        if ($path) {
            $profile->getConnection()->afterCommit(fn () => Storage::disk('local')->delete($path));
        }
    }
}
