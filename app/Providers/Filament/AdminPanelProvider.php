<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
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
            ->favicon(asset('images/icon1.png'))
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->registration()
            ->profile()
            ->brandName('Staghorn-26')
            ->brandLogo(asset('images/xsmbanner.png'))
            ->brandLogoHeight('2rem')
            ->sidebarWidth('14rem')
            ->sidebarCollapsibleOnDesktop()
            ->colors([
                'primary' => [
                    50 => 'oklch(0.97 0.04 270)',
                    100 => 'oklch(0.86 0.06 257)',
                    200 => 'oklch(0.75 0.08 254)',
                    300 => 'oklch(0.64 0.09 254)',
                    400 => 'oklch(0.54 0.1 257)',
                    500 => 'oklch(0.44 0.1 259);',
                    600 => 'oklch(0.39 0.11 262)',
                    700 => 'oklch(0.35 0.11 265)',
                    800 => 'oklch(0.31 0.11 267)',
                    900 => 'oklch(0.27 0.12 268)',
                    950 => 'oklch(0.22 0.09 266)',
                ],
                'danger' => Color::Rose,
                'gray' => Color::Gray,
                'info' => Color::Blue,
                'success' => Color::Emerald,
                'warning' => Color::Orange,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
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
            ])
            ->resourceCreatePageRedirect('index')
            ->resourceEditPageRedirect('index')
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Puppy')
                    ->icon('heroicon-o-document-text'),

                NavigationGroup::make()
                    ->label('Vaccines')
                    ->icon('heroicon-o-users'),
            ]);
    }
}
