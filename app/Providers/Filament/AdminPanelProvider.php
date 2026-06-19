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
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationItem;
use App\Filament\Pages\Auth\Login;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->renderHook(
                'panels::auth.login.form.after',
                fn () => '
                <div style="text-align:center; margin-top:15px;">
                    <a href="#" style="color:#93c5fd; text-decoration:none;">
                        ¿Olvidó su contraseña?
                    </a>
                    <span style="color:#64748b;"> | </span>
                    <a href="#" style="color:#93c5fd; text-decoration:none;">
                        Ayuda
                    </a>
                </div>
                '
            )
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->renderHook(
                'panels::body.start',
                fn() => '<style>
                    .fi-simple-layout {
                        background-image: url("/images/fondo-login.jpg") !important;
                        background-size: cover !important;
                        background-position: center !important;
                    }
                    .fi-simple-layout::before {
                        content: "";
                        position: fixed;
                        top: 0; left: 0;
                        width: 100%; height: 100%;
                        background: rgba(0,0,0,0.5);
                        z-index: 0;
                    }
                    .fi-simple-main {
                        position: relative;
                        z-index: 1;

                        background: rgba(255,255,255,0.12) !important;
                        backdrop-filter: blur(20px) !important;
                        -webkit-backdrop-filter: blur(20px) !important;

                        border-radius: 20px !important;
                        padding: 30px !important;

                        border: 1px solid rgba(255,255,255,0.25) !important;
                        box-shadow: 0 20px 50px rgba(0,0,0,0.35) !important;
                    }
                    
                    .fi-logo {
                        display: none !important;
                    }
                    .fi-simple-main::before {
                        content: "";
                        display: block;
                        width: 160px;
                        height: 160px;
                        margin: 0 auto 10px auto;

                        background-image: url("/images/logo.png");
                        background-size: contain;
                        background-repeat: no-repeat;
                        background-position: center;
                    }

                    /* VARIABLES */
                    :root {
                        --blue-50:  #eff6ff;
                        --blue-200: #bfdbfe;
                        --blue-500: #3b82f6;
                        --blue-600: #2563eb;
                        --blue-800: #1e40af;
                        --blue-900: #1e3a8a;
                        --bg-dark: #0b1326;
                    }

                    /* FONDO */
                    .fi-main, .fi-body, body {
                        background-image: url("/images/fondo-dashboard.jpg") !important;
                        background-size: cover !important;
                        background-position: center !important;
                        background-attachment: fixed !important;
                    }

                    /* SIDEBAR */
                    .fi-sidebar {
                        background: var(--bg-dark) !important;
                        border-right: 1px solid var(--blue-600) !important;
                    }
                    .fi-sidebar-item-button {
                        color: #ffffff !important;
                        border-radius: 8px !important;
                        margin: 2px 8px !important;
                    }
                    .fi-sidebar-item-button:hover {
                        background: var(--blue-800) !important;
                    }

                    /* SECCIONES Y CARDS - fondo oscuro */
                    .fi-section,
                    .fi-card,
                    .fi-ta-ctn {
                        background: rgba(11, 19, 38, 0.90) !important;
                        border-radius: 12px !important;
                        border: 1px solid rgba(96, 165, 250, 0.2) !important;
                        box-shadow: 0 4px 20px rgba(0,0,0,0.4) !important;
                    }

                    /* LETRAS BLANCAS EN TODO */
                    .fi-section *,
                    .fi-card *,
                    .fi-ta-ctn * {
                        color: #ffffff !important;
                    }

                    /* INPUTS */
                    .fi-fo-field-wrp input,
                    .fi-fo-field-wrp select,
                    .fi-fo-field-wrp textarea,
                    [data-slot="control"] {
                        background: rgba(255,255,255,0.1) !important;
                        color: #ffffff !important;
                        border: 1px solid rgba(96,165,250,0.4) !important;
                        border-radius: 8px !important;
                    }

                    /* TÍTULOS PÁGINA */
                    .fi-page-header-heading {
                        color: #ffffff !important;
                        text-shadow: 0 2px 4px rgba(0,0,0,0.5) !important;
                    }

                    /* BREADCRUMBS */
                    .fi-breadcrumbs ol li,
                    .fi-breadcrumbs ol li a {
                        color: #ffffff !important;
                    }

                    /* HEADERS TABLA */
                    .fi-ta-header-cell {
                        background: rgba(30,58,138,0.8) !important;
                        color: #93c5fd !important;
                        font-weight: 700 !important;
                    }

                    /* FILAS TABLA */
                    .fi-ta-record:hover td {
                        background: rgba(30,64,175,0.3) !important;
                    }

                    /* CARDS ESTADÍSTICAS */
                    .fi-wi-stats-overview-stat:nth-child(1) {
                        background: linear-gradient(135deg, #1e3a5f, #1d4ed8) !important;
                    }
                    .fi-wi-stats-overview-stat:nth-child(2) {
                        background: linear-gradient(135deg, #2d1b69, #5b21b6) !important;
                    }
                    .fi-wi-stats-overview-stat:nth-child(3) {
                        background: linear-gradient(135deg, #064e3b, #059669) !important;
                    }
                    .fi-wi-stats-overview-stat:nth-child(4) {
                        background: linear-gradient(135deg, #7c2d12, #c2410c) !important;
                    }
                    .fi-wi-stats-overview-stat * {
                        color: #ffffff !important;
                    }
                    
                    
                    
                    .fi-main .fi-page-content,
                    .fi-main .fi-section,
                    .fi-main .fi-sc.fi-grid,
                    .fi-main .fi-card,
                    .fi-main .fi-ta-ctn {
                        background: #0b1326 !important;
                        opacity: 1 !important;
                        backdrop-filter: none !important;
                        box-shadow: none !important;
                        border-radius: 12px !important;
                        border: 1px solid rgba(148, 163, 184, 0.15) !important;
                    }
                    

                    
                </style>'
            )
            ->colors([
                'primary' => Color::Blue,
                'gray' => Color::Slate,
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
            ]);
    }
}