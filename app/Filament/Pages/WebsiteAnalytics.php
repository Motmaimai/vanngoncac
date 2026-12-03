<?php

namespace App\Filament\Pages;

use App\Services\Library;
use App\Services\WebsiteAnalytics as Analytics;
use BackedEnum;
use Filament\Pages\Page;

class WebsiteAnalytics extends Page
{
    protected static ?string $slug = 'phan-tich-website';

    protected static ?string $title = 'Phân tích website';

    protected static ?int $navigationSort = 5;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected string $view = 'filament.pages.website-analytics';

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    protected function getViewData(): array
    {
        $period = request()->query('period');
        $days = is_string($period) && in_array($period, ['7', '30', '90'], true) ? (int) $period : 30;
        $requestedKind = request()->query('kind');
        $kind = is_string($requestedKind) && isset(Analytics::CONTENT[$requestedKind]) ? $requestedKind : 'quote';

        return app(Analytics::class)->report($days, $kind, app(Library::class)) + [
            'days' => $days,
            'kind' => $kind,
            'kinds' => Analytics::CONTENT,
        ];
    }
}
