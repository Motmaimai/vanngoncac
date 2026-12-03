<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\CreateQuote;
use App\Filament\Resources\Pages\EditQuote;
use App\Filament\Resources\Pages\ManageQuotes;
use App\Models\Quote;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class QuoteResource extends Resource
{
    protected static ?string $model = Quote::class;

    protected static string|UnitEnum|null $navigationGroup = 'Thư viện';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 10;

    protected static ?string $modelLabel = 'Câu văn';

    protected static ?string $pluralModelLabel = 'Câu văn';

    public const PUBLICATION = ['draft' => 'Bản nháp', 'published' => 'Xuất bản'];

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(['default' => 1, 'xl' => 3])->components([
            Group::make([
                Section::make('Nội dung')->icon('heroicon-o-document-text')->schema([
                    Textarea::make('content')->label('Toàn văn')->rows(7)->required()->maxLength(8000)->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, $set, $get) => $get('slug') ?: $set('slug', Str::slug(Str::words($state ?? '', 10, '')))),
                    TextInput::make('slug')->label('Đường dẫn')->prefix('/van-phong/')->required()->rules(['alpha_dash:ascii'])->maxLength(255)->unique(),
                    Textarea::make('commentary')->label('Cảm ngộ')->rows(4)->maxLength(8000),
                ]),
                Section::make('Nguồn và xác minh')->icon('heroicon-o-link')->schema([
                    Select::make('verification_status')->label('Trạng thái nguồn')->options(Quote::STATUSES)->default('unverified')->required()->live(),
                    TextInput::make('chapter_reference')->label('Tài liệu, ấn bản, chương hoặc vị trí')->maxLength(255)
                        ->required(fn (Get $get) => $get('verification_status') === 'verified'),
                    TextInput::make('source_url')->label('Liên kết nguồn')->url()->rules(['url:http,https'])->maxLength(2048)->columnSpanFull(),
                    Textarea::make('verification_note')->label('Ghi chú đối chiếu nguồn')->rows(3)->maxLength(4000)->columnSpanFull()
                        ->required(fn (Get $get) => $get('verification_status') === 'verified'),
                ])->columns(['sm' => 2]),
            ])->columnSpan(['xl' => 2]),
            Group::make([
                Section::make('Xuất bản')->icon('heroicon-o-paper-airplane')->schema([
                    Select::make('publication_status')->label('Trạng thái xuất bản')->options(self::PUBLICATION)->default('draft')->required(),
                    DateTimePicker::make('published_at')->label('Thời điểm xuất bản')->helperText('Để trống để xuất bản ngay khi lưu.'),
                    Toggle::make('is_featured')->label('Nổi bật trong kho văn phong'),
                ]),
                Section::make('Phân loại')->icon('heroicon-o-tag')->schema([
                    Select::make('author_id')->label('Tác giả')->relationship('author', 'name')->searchable(),
                    Select::make('work_id')->label('Tác phẩm')->relationship('work', 'name')->searchable(),
                    Select::make('character_id')->label('Nhân vật')->relationship('character', 'name')->searchable(),
                    Select::make('topics')->label('Chủ đề')->multiple()->relationship('topics', 'name')->searchable(),
                    Select::make('literary_type')->label('Loại văn phong')->options(Quote::TYPES),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('content')->label('Câu văn')->limit(72)->searchable(),
            TextColumn::make('publication_status')->label('Xuất bản')->badge()->formatStateUsing(fn ($state) => self::PUBLICATION[$state]),
            TextColumn::make('verification_status')->label('Nguồn')->badge()->formatStateUsing(fn ($state) => Quote::STATUSES[$state]),
            TextColumn::make('published_at')->label('Thời điểm xuất bản')->dateTime('d/m/Y H:i')->sortable(),
        ])->filters([
            SelectFilter::make('publication_status')->label('Xuất bản')->options(self::PUBLICATION),
            SelectFilter::make('verification_status')->label('Nguồn')->options(Quote::STATUSES),
        ])->recordActions([
            Action::make('preview')->label('Xem trước')->url(fn (Quote $record) => route('quotes.preview', $record))->openUrlInNewTab(),
            EditAction::make(),
            DeleteAction::make(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageQuotes::route('/'),
            'create' => CreateQuote::route('/create'),
            'edit' => EditQuote::route('/{record}/edit'),
        ];
    }
}
