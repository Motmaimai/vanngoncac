<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\CharacterResource;
use Filament\Resources\Pages\EditRecord;

class EditCharacter extends EditRecord
{
    protected static string $resource = CharacterResource::class;
}
