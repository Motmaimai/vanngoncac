<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Resources\Pages\ListRecords;

class ManageSettings extends ListRecords
{
    protected static string $resource = SiteSettingResource::class;
}
