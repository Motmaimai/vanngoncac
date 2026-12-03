<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\CharacterResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCharacter extends CreateRecord
{
    protected static string $resource = CharacterResource::class;
}
