<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\ManageWorks;
use App\Filament\Resources\Pages\CreateWork;
use App\Filament\Resources\Pages\EditWork;
use App\Models\Work;
use BackedEnum;
use UnitEnum;

class WorkResource extends CatalogResource
{
    protected static ?string $model = Work::class;

    protected static string|UnitEnum|null $navigationGroup = 'Thư viện';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?int $navigationSort = 20;

    protected static ?string $modelLabel = 'Tác phẩm';

    protected static ?string $pluralModelLabel = 'Tác phẩm';

    public static function getPages(): array
    {
        return [
            'index' => ManageWorks::route('/'),
            'create' => CreateWork::route('/create'),
            'edit' => EditWork::route('/{record}/edit'),
        ];
    }
}
