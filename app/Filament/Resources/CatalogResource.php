<?php

namespace App\Filament\Resources;

use App\Models\Character;
use App\Models\Topic;
use App\Models\Work;
use App\Services\Literature\Artwork;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

abstract class CatalogResource extends Resource
{
    public static function form(Schema $schema): Schema
    {
        $relationships = match (static::getModel()) {
            Character::class => [
                Select::make('work_id')->label('Tác phẩm')->relationship('work', 'name')->searchable()->columnSpanFull(),
            ],
            Work::class => [
                Select::make('author_id')->label('Tác giả')->relationship('author', 'name')->searchable(),
                Select::make('topics')->label('Chủ đề biên tập')->multiple()->relationship('topics', 'name')->searchable(),
            ],
            default => [],
        };
        $artwork = match (static::getModel()) {
            Work::class => ArtworkField::make('cover_path', 'Ảnh bìa', 'covers')->helperText('Ưu tiên ảnh dọc tỷ lệ 2:3.'),
            Topic::class => ArtworkField::make('thumbnail_path', 'Ảnh chủ đề', 'topics')->helperText('Ưu tiên ảnh ngang tỷ lệ 16:9.'),
            default => ArtworkField::make('portrait_path', 'Ảnh chân dung', 'portraits/'.static::getSlug())
                ->imagePreviewHeight('220')->helperText('Ưu tiên ảnh dọc tỷ lệ 4:5.'),
        };

        return $schema->columns(['default' => 1, 'xl' => 3])->components([
            Group::make([
                Section::make('Thông tin hồ sơ')->icon('heroicon-o-document-text')->schema([
                    TextInput::make('name')->label('Tên')->required()->maxLength(255)->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, $set, $get) => $get('slug') ?: $set('slug', Str::slug($state ?? ''))),
                    TextInput::make('original_name')->label('Tên nguyên bản')->maxLength(255),
                    TextInput::make('slug')->label('Đường dẫn')->required()->rules(['alpha_dash:ascii'])->maxLength(255)->unique()
                        ->helperText('Tự điền từ tên khi để trống.')->columnSpanFull(),
                    ...$relationships,
                    Textarea::make('short_description')->label('Giới thiệu ngắn')->maxLength(600)->rows(3)->columnSpanFull(),
                    Textarea::make('description')->label('Hồ sơ đầy đủ')->maxLength(4000)->rows(7)->columnSpanFull(),
                ])->columns(['sm' => 2]),
                Section::make('Nguồn tham khảo')->icon('heroicon-o-link')->schema([
                    Repeater::make('references')->hiddenLabel()->schema([
                        TextInput::make('label')->label('Tên nguồn')->required()->maxLength(255),
                        TextInput::make('url')->label('URL nguồn')->required()->rules(['url:http,https'])->maxLength(2048),
                        Select::make('kind')->label('Loại nguồn')->options([
                            'publisher' => 'Nền tảng hoặc nhà xuất bản', 'author' => 'Tác giả', 'interview' => 'Phỏng vấn',
                            'research' => 'Nghiên cứu', 'reference' => 'Tài liệu tham khảo', 'adaptation' => 'Chuyển thể',
                        ])->required(),
                        TextInput::make('checked_on')->label('Ngày kiểm tra')->rules(['nullable', 'date_format:Y-m-d'])->placeholder('YYYY-MM-DD'),
                    ])->itemLabel(fn (array $state) => $state['label'] ?? null)
                        ->defaultItems(0)->columns(['sm' => 2])->addActionLabel('Thêm nguồn'),
                ])->collapsible(),
            ])->columnSpan(['xl' => 2]),
            Group::make([
                Section::make('Hiển thị')->icon('heroicon-o-eye')->schema([
                    Select::make('catalog_status')->label('Hiển thị hồ sơ')
                        ->options(['published' => 'Công khai', 'draft' => 'Bản nháp'])->placeholder('Theo câu văn đã xuất bản'),
                    TextInput::make('sort_order')->label('Thứ tự')->integer()->minValue(0)->maxValue(65535)->default(0)->required(),
                ]),
                Section::make('Hình ảnh')->icon('heroicon-o-photo')->description('JPEG, PNG hoặc WebP. Tối đa 4 MB mỗi ảnh.')->schema([
                    $artwork,
                    ArtworkField::make('banner_path', 'Ảnh banner', 'banners/'.static::getSlug())->helperText('Ưu tiên ảnh ngang.'),
                    Select::make('artwork_key')->label('Họa tiết thay thế')->options(array_map(fn (array $motif) => $motif[0], Artwork::MOTIFS)),
                ])->collapsible(),
                Section::make('SEO')->icon('heroicon-o-magnifying-glass')->schema([
                    TextInput::make('meta_title')->label('Tiêu đề SEO')->maxLength(80),
                    Textarea::make('meta_description')->label('Mô tả SEO')->maxLength(180)->rows(3),
                ])->collapsible(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Tên')->searchable()->sortable(),
            TextColumn::make('slug')->label('Đường dẫn'),
            TextColumn::make('catalog_status')->label('Hồ sơ')->badge()->formatStateUsing(fn ($state) => ['published' => 'Công khai', 'draft' => 'Bản nháp'][$state] ?? $state)->placeholder('Theo câu văn'),
        ])->recordActions([EditAction::make(), DeleteAction::make()])->defaultSort('name');
    }
}
