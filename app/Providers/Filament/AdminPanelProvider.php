<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\CustomRegister;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Navigation\NavigationGroup;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Support\Facades\FilamentView;  // ← TAMBAH INI
use Illuminate\Support\Facades\Blade;       // ← TAMBAH INI

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        FilamentView::registerRenderHook(
            'panels::head.end',
            fn () => Blade::render('<style>
                html body img.fi-logo {
                    height: 8rem !important;
                    width: auto !important;
                    max-width: none !important;
                }
            </style>'),
        );
        
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->registration(CustomRegister::class)
            ->passwordReset()
            ->brandName('')
            ->brandName('')
            ->brandLogo(asset('images/logo_shamara.png'))
            ->brandLogoHeight('8rem')
            ->defaultThemeMode(\Filament\Enums\ThemeMode::Light)
            ->colors([
                'primary' => Color::hex('#0f670b'),
                'gray'    => Color::hex('#6b7280'),  
            ])
            ->navigationGroups([
                NavigationGroup::make('Produksi'),
                             
                NavigationGroup::make('Keuangan')
                    ->collapsed(),
                NavigationGroup::make('Market')
                    ->collapsed(),
                NavigationGroup::make('Filament Shield')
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
            ->widgets([
                AccountWidget::class,
               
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
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}