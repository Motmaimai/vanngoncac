<?php

namespace App\Providers\Filament;

use App\Http\Middleware\NoIndex;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Vạn Ngôn Các')
            ->maxContentWidth(Width::Full)
            ->unsavedChangesAlerts()
            ->bootUsing(function (): void {
                CreateRecord::stickyFormActions();
                EditRecord::stickyFormActions();
            })
            ->databaseTransactions()
            ->strictAuthorization()
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups(['Thư viện', 'Cấu hình'])
            ->colors([
                'primary' => [
                    50 => Color::convertToOklch('#F0F6F0'),
                    100 => Color::convertToOklch('#E1EBE0'),
                    200 => Color::convertToOklch('#C9DDCB'),
                    300 => Color::convertToOklch('#B9D0BB'),
                    400 => Color::convertToOklch('#A8C5AB'),
                    500 => Color::convertToOklch('#607765'),
                    600 => Color::convertToOklch('#465C4B'),
                    700 => Color::convertToOklch('#384B3D'),
                    800 => Color::convertToOklch('#29382E'),
                    900 => Color::convertToOklch('#202B23'),
                    950 => Color::convertToOklch('#141916'),
                ],
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                NoIndex::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
