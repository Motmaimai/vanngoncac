<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\QuoteResource;
use App\Services\QuoteEditor;
use Filament\Resources\Pages\CreateRecord;

class CreateQuote extends CreateRecord
{
    protected static string $resource = QuoteResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return app(QuoteEditor::class)->validate($data);
    }
}
