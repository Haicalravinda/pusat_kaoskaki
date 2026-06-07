<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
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
            ->login(\App\Filament\Pages\Auth\CustomLogin::class)
            ->profile()
            ->authGuard('admin')
            ->brandName('SDM Pusat Kaos Kaki')
            ->font('Outfit')
            ->sidebarCollapsibleOnDesktop()
            ->databaseNotifications()
            ->colors([
                'primary' => \Filament\Support\Colors\Color::hex('#1E3A5F'), // Navy Blue - brand color
                'gray' => \Filament\Support\Colors\Color::Slate,
                'danger' => \Filament\Support\Colors\Color::Rose,
                'info' => \Filament\Support\Colors\Color::Sky,
                'success' => \Filament\Support\Colors\Color::Emerald,
                'warning' => \Filament\Support\Colors\Color::Amber,
            ])
            ->renderHook(
                \Filament\View\PanelsRenderHook::BODY_START,
                fn (): string => \Illuminate\Support\Facades\Blade::render('
                     <style>
                        /* SDM Pusat Kaos Kaki — Premium Glassmorphic Admin Theme */
                        :root {
                            --sdm-navy: #1E3A5F;
                            --sdm-blue: #1976D2;
                            --sdm-accent: #E53935;
                            --sdm-surface: #F8FAFC;
                        }

                        /* Luxury radial gradient background for main dashboard */
                        body { 
                            background: radial-gradient(circle at top right, #F1F5F9, #EEF2F6 60%, #E2E8F0 100%) !important; 
                            color: #1E293B !important; 
                        }


                        /* Clean Sidebar */
                        .fi-sidebar {
                            background: linear-gradient(180deg, #070B19 0%, #101B37 100%) !important;
                            border-right: none !important;
                            box-shadow: 6px 0 35px rgba(7, 11, 25, 0.15) !important;
                            z-index: 30 !important;
                        }
                        .fi-sidebar-header { padding: 1.75rem 1.5rem !important; }
                        .fi-sidebar-header h1 { 
                            font-weight: 900 !important; 
                            letter-spacing: 0.15em !important; 
                            color: white !important;
                            font-size: 1.15rem !important;
                        }

                        /* Sidebar Nav Items */
                        .fi-sidebar-item-button {
                            background: transparent !important;
                            margin: 3px 0.85rem !important;
                            padding: 0.7rem 1.1rem !important;
                            border-radius: 0.85rem !important;
                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                        }
                        .fi-sidebar-item-button:hover { 
                            background: rgba(255,255,255,0.06) !important; 
                        }
                        .fi-sidebar-item-button .fi-sidebar-item-label {
                            color: rgba(255,255,255,0.55) !important;
                            font-weight: 500 !important;
                            font-size: 0.85rem !important;
                        }
                        .fi-sidebar-item-button .fi-sidebar-item-icon {
                            color: rgba(255,255,255,0.35) !important;
                        }

                        /* Active Menu Item */
                        .fi-sidebar-item-active .fi-sidebar-item-button {
                            background: linear-gradient(90deg, rgba(25, 118, 210, 0.25) 0%, rgba(0, 201, 255, 0.1) 100%) !important;
                            border-left: 3px solid #00C9FF !important;
                        }
                        .fi-sidebar-item-active .fi-sidebar-item-label {
                            color: white !important;
                            font-weight: 700 !important;
                        }
                        .fi-sidebar-item-active .fi-sidebar-item-icon {
                            color: #00C9FF !important;
                        }

                        /* Sidebar Group Labels */
                        .fi-sidebar-group-label {
                            color: rgba(255,255,255,0.25) !important;
                            font-size: 0.7rem !important;
                            letter-spacing: 0.12em !important;
                            text-transform: uppercase !important;
                            font-weight: 800 !important;
                            padding-left: 1.5rem !important;
                        }

                        /* Main Content */
                        /* Hide the default page heading ONLY on dashboard (which has sdm-dark-banner) */
                        .fi-page:has(.sdm-dark-banner) .fi-header { display: none !important; }
                        .fi-header-heading { 
                            font-weight: 900 !important; 
                            font-size: 1.85rem !important; 
                            letter-spacing: -0.03em !important;
                            color: #0A1128 !important;
                        }
                        /* Tighter gap between widget rows on dashboard — only target the widget grid */
                        .fi-page:has(.sdm-dark-banner) .fi-dashboard-page > section > div > div > .grid { gap: 1rem !important; }

                        /* === Layout & Sidebar Shift Fixes === */
                        @media (min-width: 1024px) {
                            /* When sidebar is open */
                            .fi-main-ctn.fi-main-ctn-sidebar-open {
                                padding-inline-start: 16rem !important;
                            }
                            /* When sidebar is collapsed */
                            .fi-main-ctn:not(.fi-main-ctn-sidebar-open) {
                                padding-inline-start: 5rem !important;
                            }
                        }

                        /* Premium White Glassmorphism Cards */
                        .fi-card:not(:has(.sdm-dark-banner)), .fi-section:not(:has(.sdm-dark-banner)) {
                            background: rgba(255, 255, 255, 0.9) !important;
                            backdrop-filter: blur(10px) !important;
                            border: 1px solid rgba(226, 232, 240, 0.8) !important;
                            border-radius: 1.5rem !important;
                            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.03) !important;
                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                        }
                        .fi-card:not(:has(.sdm-dark-banner)):hover, .fi-section:not(:has(.sdm-dark-banner)):hover {
                            box-shadow: 0 15px 40px -10px rgba(15, 23, 42, 0.08) !important;
                        }

                        /* If a section contains our custom dark banner, make the wrapper section completely transparent and borderless! */
                        .fi-section:has(.sdm-dark-banner),
                        .fi-card:has(.sdm-dark-banner),
                        .fi-wi:has(.sdm-dark-banner) {
                            background: transparent !important;
                            border: none !important;
                            box-shadow: none !important;
                            padding: 0 !important;
                        }
                        .fi-wi:has(.sdm-dark-banner) > div {
                            padding: 0 !important;
                        }

                        /* Custom Dark Banner Styles (Compile-Safe) */
                        .sdm-dark-banner {
                            background: linear-gradient(135deg, #070B19 0%, #101B37 100%) !important;
                            border: 1px solid rgba(255, 255, 255, 0.08) !important;
                            border-radius: 2rem !important;
                            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4) !important;
                            overflow: hidden !important;
                            padding: 2.5rem !important;
                            position: relative !important;
                        }

                        /* Force layout structural flexbox to prevent squishing */
                        .sdm-dark-banner > div.relative {
                            display: flex !important;
                            flex-direction: column !important;
                            gap: 1.5rem !important;
                            z-index: 10 !important;
                        }
                        @media (min-width: 768px) {
                            .sdm-dark-banner > div.relative {
                                flex-direction: row !important;
                                align-items: center !important;
                                justify-content: space-between !important;
                                gap: 3rem !important;
                                padding: 1rem !important;
                            }
                        }

                        /* Text colors and shadows */
                        .sdm-dark-banner h1, 
                        .sdm-dark-banner h2 {
                            color: #ffffff !important;
                            font-weight: 900 !important;
                            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.3) !important;
                        }
                        .sdm-dark-banner p {
                            color: rgba(255, 255, 255, 0.8) !important;
                            font-size: 0.95rem !important;
                            line-height: 1.6 !important;
                        }
                        .sdm-dark-banner span {
                            color: rgba(255, 255, 255, 0.9) !important;
                        }

                        /* Header subtext/badge */
                        .sdm-dark-banner .inline-flex {
                            background: rgba(255, 255, 255, 0.05) !important;
                            border: 1px solid rgba(255, 255, 255, 0.1) !important;
                            padding: 0.4rem 1rem !important;
                            border-radius: 9999px !important;
                        }
                        .sdm-dark-banner .inline-flex span {
                            color: #00C9FF !important;
                            font-weight: 800 !important;
                            letter-spacing: 0.1em !important;
                        }

                        /* Stats section wrapping */
                        .sdm-dark-banner div.flex-wrap {
                            display: flex !important;
                            flex-wrap: wrap !important;
                            gap: 1rem !important;
                            margin-top: 1.5rem !important;
                        }

                        /* Stat cards */
                        .sdm-dark-banner .group\/stat {
                            background: rgba(255, 255, 255, 0.04) !important;
                            border: 1px solid rgba(255, 255, 255, 0.08) !important;
                            border-radius: 1.25rem !important;
                            padding: 1rem 1.5rem !important;
                            min-width: 140px !important;
                            display: flex !important;
                            flex-direction: column !important;
                            gap: 0.25rem !important;
                        }
                        .sdm-dark-banner .group\/stat:hover {
                            background: rgba(255, 255, 255, 0.08) !important;
                            border-color: rgba(255, 255, 255, 0.15) !important;
                        }
                        .sdm-dark-banner .group\/stat p {
                            margin: 0 !important;
                        }
                        /* Stat card labels */
                        .sdm-dark-banner .group\/stat p:first-of-type,
                        .sdm-dark-banner .group\/stat p.text-blue-200,
                        .sdm-dark-banner .group\/stat p.text-purple-200,
                        .sdm-dark-banner .group\/stat p.text-emerald-200 {
                            color: rgba(255, 255, 255, 0.6) !important;
                            font-size: 0.75rem !important;
                            font-weight: 700 !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.08em !important;
                        }
                        /* Stat numbers */
                        .sdm-dark-banner .group\/stat p.text-3xl {
                            color: #ffffff !important;
                            font-size: 2rem !important;
                            font-weight: 900 !important;
                        }

                        /* Sidebar hover refinements */
                        .fi-sidebar-item-button:hover .fi-sidebar-item-label {
                            color: #ffffff !important;
                        }
                        .fi-sidebar-item-button:hover .fi-sidebar-item-icon {
                            color: #00C9FF !important;
                        }

                        /* Sidebar Logout Button */
                        .sdm-logout-btn {
                            width: 100% !important;
                            display: flex !important;
                            align-items: center !important;
                            gap: 0.75rem !important;
                            padding: 0.75rem 1rem !important;
                            font-size: 0.875rem !important;
                            font-weight: 700 !important;
                            color: #ef4444 !important; /* red-500 */
                            background: rgba(239, 68, 68, 0.1) !important;
                            border: 1px solid rgba(239, 68, 68, 0.2) !important;
                            border-radius: 0.75rem !important;
                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                            cursor: pointer !important;
                        }
                        .sdm-logout-btn:hover {
                            background: #ef4444 !important;
                            color: #ffffff !important;
                            border-color: #ef4444 !important;
                            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3) !important;
                        }
                        .sdm-logout-btn svg {
                            color: inherit !important;
                        }

                        /* Stats Cards styling */
                        .fi-wi-stats-overview-stat {
                            background: rgba(255, 255, 255, 0.95) !important;
                            border: 1px solid rgba(226, 232, 240, 0.8) !important;
                            border-radius: 1.5rem !important;
                            box-shadow: 0 10px 25px -10px rgba(15, 23, 42, 0.02) !important;
                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                        }
                        .fi-wi-stats-overview-stat:hover {
                            transform: translateY(-3px) !important;
                            box-shadow: 0 15px 35px -10px rgba(15, 23, 42, 0.08) !important;
                        }

                        /* Topbar styling */
                        .fi-topbar { 
                            background: rgba(255, 255, 255, 0.9) !important; 
                            backdrop-filter: blur(10px) !important;
                            border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important; 
                            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02) !important;
                        }

                        /* Tables styling */
                        .fi-ta-table thead th {
                            font-size: 0.75rem !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.06em !important;
                            font-weight: 800 !important;
                            color: #475569 !important;
                        }
                    </style>
                '),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                \App\Filament\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\WelcomeBanner::class,
                \App\Filament\Widgets\QuickActions::class,
                \App\Filament\Widgets\RecentOrdersWidget::class,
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
            ->renderHook(
                \Filament\View\PanelsRenderHook::SIDEBAR_NAV_END,
                fn (): string => \Illuminate\Support\Facades\Blade::render('
                    <form method="POST" action="{{ filament()->getLogoutUrl() }}" class="px-4 mt-6 mb-4">
                        @csrf
                        <button type="submit" class="sdm-logout-btn">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout / Keluar
                        </button>
                    </form>
                ')
            );
    }
}
