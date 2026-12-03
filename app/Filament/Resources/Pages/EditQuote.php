<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\QuoteResource;
use App\Services\QuoteEditor;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditQuote extends EditRecord
{
    protected static string $resource = QuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')->label('Xem trước')->icon('heroicon-o-eye')
                ->url(fn () => route('quotes.preview', $this->getRecord()))->openUrlInNewTab(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return app(QuoteEditor::class)->validate($data);
    }
}
