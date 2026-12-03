<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\CreateCharacter;
use App\Filament\Resources\Pages\EditCharacter;
use App\Filament\Resources\Pages\ManageCharacters;
use App\Models\Character;
use BackedEnum;
use UnitEnum;

class CharacterResource extends CatalogResource
{
    protected static ?string $model = Character::class;

    protected static string|UnitEnum|null $navigationGroup = 'Thư viện';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-circle';

    protected static ?int $navigationSort = 40;

    protected static ?string $modelLabel = 'Nhân vật';

    protected static ?string $pluralModelLabel = 'Nhân vật';

    public static function getPages(): array
    {
        return [
            'index' => ManageCharacters::route('/'),
            'create' => CreateCharacter::route('/create'),
            'edit' => EditCharacter::route('/{record}/edit'),
        ];
    }
}
