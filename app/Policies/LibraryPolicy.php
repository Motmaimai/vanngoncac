<?php

namespace App\Policies;

use App\Models\QuoteImage;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class LibraryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin === true;
    }

    public function view(User $user, Model $record): bool
    {
        return $user->is_admin === true;
    }

    public function update(User $user, Model $record): bool
    {
        return $user->is_admin === true;
    }

    public function create(User $user): bool
    {
        return $user->is_admin === true;
    }

    public function delete(User $user, Model $record): bool
    {
        if (! $user->is_admin || $record instanceof SiteSetting) {
            return false;
        }

        return $record instanceof QuoteImage || ! $record->quotes()->exists();
    }
}
