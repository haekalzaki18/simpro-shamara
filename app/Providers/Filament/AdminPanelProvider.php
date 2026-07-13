<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\CustomRegister;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Assets\Js;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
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
            ->maxContentWidth(Width::Full)
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->registration(CustomRegister::class)
            ->passwordReset()
            ->brandName('')
            ->brandLogo(asset('images/logo_shamara.png'))
            ->brandLogoHeight('8rem')
            ->defaultThemeMode(ThemeMode::Light)
            ->colors([
                'primary' => [
                    50  => '#f0fdf0',
                    100 => '#dcfce7',
                    200 => '#bbf7d0',
                    300 => '#86efac',
                    400 => '#4ade80',
                    500 => '#0f670b',
                    600 => '#f0f7f0',
                    700 => '#3a2a0a',
                    800 => '#2d2008',
                    900 => '#1a1205',
                    950 => '#0d0903',
                ],
                'gray' => Color::hex('#6b7280'),
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('MASTER DATA'),

                NavigationGroup::make()
                    ->label('MARKET'),

                NavigationGroup::make()
                    ->label('PRODUKSI'),

                NavigationGroup::make()
                    ->label('KEUANGAN'),

                NavigationGroup::make()
                    ->label('Filament Shield')
                    ->collapsed(),
            ])
            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\\Filament\\Widgets'
            )
            ->widgets([])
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
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->assets([
                Js::make('gold-particles', asset('js/filament-particles.js')),
            ]);
    }
}