<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\ManageTopics;
use App\Filament\Resources\Pages\CreateTopic;
use App\Filament\Resources\Pages\EditTopic;
use App\Models\Topic;
use BackedEnum;
use UnitEnum;

class TopicResource extends CatalogResource
{
    protected static ?string $model = Topic::class;

    protected static string|UnitEnum|null $navigationGroup = 'Thư viện';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static ?int $navigationSort = 50;

    protected static ?string $modelLabel = 'Chủ đề';

    protected static ?string $pluralModelLabel = 'Chủ đề';

    public static function getPages(): array
    {
        return [
            'index' => ManageTopics::route('/'),
            'create' => CreateTopic::route('/create'),
            'edit' => EditTopic::route('/{record}/edit'),
        ];
    }
}
