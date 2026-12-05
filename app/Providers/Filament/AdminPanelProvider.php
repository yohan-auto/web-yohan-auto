<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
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
            ->brandName('Yohan Auto')
            ->brandLogo(asset('images/logo-yohan-auto.png'))
            ->brandLogoHeight('40px')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): string => <<<'HTML'
                    <style>
                        /* Background seluruh sidebar */
                        .fi-sidebar,
                        .fi-sidebar-header,
                        .fi-sidebar-nav {
                            background-color: #b91c1c !important;
                        }

                        /* Tulisan menu dan grup */
                        .fi-sidebar .fi-sidebar-item-label,
                        .fi-sidebar .fi-sidebar-group-label {
                            color: #ffffff !important;
                        }

                        /* Ikon menu */
                        .fi-sidebar .fi-sidebar-item-icon {
                            color: #ffffff !important;
                        }

                        /* Tombol menu */
                        .fi-sidebar .fi-sidebar-item-button {
                            color: #ffffff !important;
                            background-color: transparent !important;
                            border-radius: 8px;
                        }

                        /* Hover menu */
                        .fi-sidebar .fi-sidebar-item-button:hover {
                            background-color: #991b1b !important;
                            color: #ffffff !important;
                        }

                        /* Tulisan tetap putih saat hover */
                        .fi-sidebar .fi-sidebar-item-button:hover .fi-sidebar-item-label {
                            color: #ffffff !important;
                        }

                        /* Ikon tetap putih saat hover */
                        .fi-sidebar .fi-sidebar-item-button:hover .fi-sidebar-item-icon {
                            color: #ffffff !important;
                        }

                        /* Background menu aktif */
                        .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-button,
                        .fi-sidebar .fi-sidebar-item.fi-active .fi-sidebar-item-button,
                        .fi-sidebar .fi-sidebar-item-button.fi-active,
                        .fi-sidebar .fi-sidebar-item-button[aria-current="page"],
                        .fi-sidebar a[aria-current="page"] {
                            background-color: #7f1d1d !important;
                            color: #ffffff !important;
                        }

                        /* Tulisan menu aktif */
                        .fi-sidebar .fi-sidebar-item.fi-active .fi-sidebar-item-label,
                        .fi-sidebar .fi-sidebar-item-button[aria-current="page"] .fi-sidebar-item-label,
                        .fi-sidebar a[aria-current="page"] .fi-sidebar-item-label {
                            color: #ffffff !important;
                        }

                        /* Ikon menu aktif */
                        .fi-sidebar .fi-sidebar-item.fi-active .fi-sidebar-item-icon,
                        .fi-sidebar .fi-sidebar-item-button[aria-current="page"] .fi-sidebar-item-icon,
                        .fi-sidebar a[aria-current="page"] .fi-sidebar-item-icon {
                            color: #ffffff !important;
                        }

                        /* Badge menu */
                        .fi-sidebar .fi-sidebar-item-badge {
                            background-color: #ffffff !important;
                            color: #b91c1c !important;
                        }

                        /* Header sidebar */
                        .fi-sidebar-header {
                            border-bottom: 1px solid #dc2626;
                        }
                    </style>
                HTML
            )
            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\Filament\Resources'
            )
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\Filament\Pages'
            )
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\Filament\Widgets'
            )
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
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
