<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Providers\Filament;

use App\Filament\Widgets\EventTrendChartWidget;
use App\Filament\Widgets\LatestPendingEventsWidget;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Filament\Widgets\UserRegistrationsWidget;
use App\Http\Middleware\EnsureUserIsNotBanned;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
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
            ->brandName('Eventra')
            ->brandLogo(asset('logo.png'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('favicon.png'))
            ->darkMode(true)
            ->maxContentWidth(Width::Full)
            ->colors([
                'primary' => Color::hex('#C2410C'),
                'gray' => Color::Stone,
                'danger' => Color::hex('#B91C1C'),
                'success' => Color::hex('#15803D'),
                'warning' => Color::hex('#B45309'),
                'info' => Color::hex('#1D4ED8'),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(
                    '<style>
                        @font-face { font-family: "JetBrainsMono Nerd Font"; src: url("/fonts/jetbrains-mono/JetBrainsMonoNerdFont-Regular.woff2") format("woff2"); font-weight: 400; font-display: swap; }
                        @font-face { font-family: "JetBrainsMono Nerd Font"; src: url("/fonts/jetbrains-mono/JetBrainsMonoNerdFont-Medium.woff2") format("woff2"); font-weight: 500; font-display: swap; }
                        @font-face { font-family: "JetBrainsMono Nerd Font"; src: url("/fonts/jetbrains-mono/JetBrainsMonoNerdFont-SemiBold.woff2") format("woff2"); font-weight: 600; font-display: swap; }
                        @font-face { font-family: "JetBrainsMono Nerd Font"; src: url("/fonts/jetbrains-mono/JetBrainsMonoNerdFont-Bold.woff2") format("woff2"); font-weight: 700; font-display: swap; }
                        :root, body, .fi-body { font-family: "JetBrainsMono Nerd Font", ui-monospace, SFMono-Regular, Menlo, monospace !important; }
                    </style>',
                ),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                StatsOverviewWidget::class,
                LatestPendingEventsWidget::class,
                UserRegistrationsWidget::class,
                EventTrendChartWidget::class,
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
                EnsureUserIsNotBanned::class,
            ]);
    }
}
