<?php

namespace App\Observers;

use App\Models\QuoteImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class QuoteImageObserver
{
    public function updated(QuoteImage $image): void
    {
        if ($image->wasChanged('path')) {
            $this->removeAfterCommit($image->getOriginal('path'));
        }
    }

    public function deleted(QuoteImage $image): void
    {
        $this->removeAfterCommit($image->path);
    }

    private function removeAfterCommit(string $path): void
    {
        DB::afterCommit(fn () => Storage::disk('local')->delete($path));
    }
}
