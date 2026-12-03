<?php

namespace App\Policies;

use App\Models\Quote;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class QuotePolicy extends LibraryPolicy
{
    public function delete(User $user, Model $record): bool
    {
        return $record instanceof Quote && $user->is_admin && ! $record->images()->exists();
    }

    public function verify(User $user): bool
    {
        return $user->is_admin === true;
    }
}
