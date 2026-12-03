<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\ManageSettings;
use App\Filament\Resources\Pages\EditSettings;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static string|UnitEnum|null $navigationGroup = 'Cấu hình';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 10;

    protected static ?string $modelLabel = 'Cài đặt website';

    protected static ?string $pluralModelLabel = 'Cài đặt website';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(['default' => 1, 'xl' => 3])->components([
            Section::make('Nhận diện và nội dung')->icon('heroicon-o-document-text')->schema([
                TextInput::make('brand')->label('Tên thư viện')->required()->maxLength(80),
                TextInput::make('slogan')->label('Slogan')->required()->maxLength(140),
                Textarea::make('intro')->label('Giới thiệu trang chủ')->required()->maxLength(1000)->rows(6)->columnSpanFull(),
                Textarea::make('seo_description')->label('Mô tả SEO mặc định')->required()->maxLength(160)->rows(3)->columnSpanFull(),
                TextInput::make('hero_destination')->label('Đường dẫn Bước vào thư các')->maxLength(500)
                    ->regex('~^/(?!/)[a-zA-Z0-9/_-]*(?:\?[a-zA-Z0-9%_&=+-]*)?(?:#[a-zA-Z0-9_-]+)?$~D')
                    ->placeholder('/van-phong')->columnSpanFull(),
            ])->columns(['sm' => 2])->columnSpan(['xl' => 2]),
            Section::make('Ảnh mở đầu')->icon('heroicon-o-photo')->schema([
                ArtworkField::make('hero_path', 'Ảnh desktop', 'homepage')->helperText('Ảnh ngang. Trang chủ dùng tranh thủy mặc mặc định khi để trống.'),
                ArtworkField::make('hero_mobile_path', 'Ảnh mobile', 'homepage')->helperText('Ảnh dọc, ưu tiên WebP.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('brand')->label('Tên thư viện'),
            TextColumn::make('slogan')->label('Slogan')->wrap(),
        ])->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSettings::route('/'),
            'edit' => EditSettings::route('/{record}/edit'),
        ];
    }
}
