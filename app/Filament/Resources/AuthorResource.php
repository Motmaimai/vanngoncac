<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\CreateAuthor;
use App\Filament\Resources\Pages\EditAuthor;
use App\Filament\Resources\Pages\ManageAuthors;
use App\Models\Author;
use BackedEnum;
use UnitEnum;

class AuthorResource extends CatalogResource
{
    protected static ?string $model = Author::class;

    protected static string|UnitEnum|null $navigationGroup = 'Thư viện';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-pencil-square';

    protected static ?int $navigationSort = 30;

    protected static ?string $modelLabel = 'Tác giả';

    protected static ?string $pluralModelLabel = 'Tác giả';

    public static function getPages(): array
    {
        return [
            'index' => ManageAuthors::route('/'),
            'create' => CreateAuthor::route('/create'),
            'edit' => EditAuthor::route('/{record}/edit'),
        ];
    }
}
