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

class OwnerPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('owner')
            ->path('owner')
            ->profile()
            ->authGuard('admin')
            ->brandName('SDM Pusat Kaos Kaki — Owner')
            ->font('Outfit')
            ->sidebarCollapsibleOnDesktop()
            ->databaseNotifications()
            ->colors([
                'primary' => Color::Amber,
                'gray' => Color::Slate,
                'danger' => Color::Rose,
                'info' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
            ])
            ->renderHook(
                \Filament\View\PanelsRenderHook::BODY_START,
                fn (): string => \Illuminate\Support\Facades\Blade::render('
                     <style>
                        /* ═══════════════════════════════════════════════
                           SDM Pusat Kaos Kaki — Owner Executive Theme
                           Premium Gold/Amber with Dark Sidebar
                        ═══════════════════════════════════════════════ */

                        :root {
                            --owner-gold: #F59E0B;
                            --owner-amber: #D97706;
                            --owner-dark: #1C1917;
                        }

                        /* === Body Background === */
                        body { 
                            background: linear-gradient(135deg, #FFFBEB 0%, #F8FAFC 40%, #FEF3C7 100%) !important; 
                            color: #1E293B !important; 
                        }

                        /* === Sidebar === */
                        .fi-sidebar {
                            background: linear-gradient(180deg, #0C0A09 0%, #1C1917 50%, #292524 100%) !important;
                            border-right: 1px solid rgba(245, 158, 11, 0.1) !important;
                            box-shadow: 6px 0 40px rgba(12, 10, 9, 0.2) !important;
                            z-index: 30 !important;
                        }
                        .fi-sidebar-header { padding: 1.75rem 1.5rem !important; }
                        .fi-sidebar-header h1 { 
                            font-weight: 900 !important; 
                            letter-spacing: 0.12em !important; 
                            color: white !important;
                            font-size: 1.1rem !important;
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
                            background: rgba(245, 158, 11, 0.08) !important; 
                        }
                        .fi-sidebar-item-button .fi-sidebar-item-label {
                            color: rgba(255,255,255,0.55) !important;
                            font-weight: 500 !important;
                            font-size: 0.85rem !important;
                        }
                        .fi-sidebar-item-button .fi-sidebar-item-icon {
                            color: rgba(255,255,255,0.35) !important;
                        }
                        .fi-sidebar-item-button:hover .fi-sidebar-item-label { color: #ffffff !important; }
                        .fi-sidebar-item-button:hover .fi-sidebar-item-icon { color: #F59E0B !important; }

                        /* Active Menu Item */
                        .fi-sidebar-item-active .fi-sidebar-item-button {
                            background: linear-gradient(90deg, rgba(245, 158, 11, 0.15) 0%, rgba(251, 191, 36, 0.05) 100%) !important;
                            border-left: 3px solid #F59E0B !important;
                        }
                        .fi-sidebar-item-active .fi-sidebar-item-label {
                            color: white !important;
                            font-weight: 700 !important;
                        }
                        .fi-sidebar-item-active .fi-sidebar-item-icon {
                            color: #F59E0B !important;
                        }

                        /* Sidebar Group Labels */
                        .fi-sidebar-group-label {
                            color: rgba(245, 158, 11, 0.4) !important;
                            font-size: 0.7rem !important;
                            letter-spacing: 0.12em !important;
                            text-transform: uppercase !important;
                            font-weight: 800 !important;
                            padding-left: 1.5rem !important;
                        }

                        /* === Main Content === */
                        .fi-header-heading { 
                            font-weight: 900 !important; 
                            font-size: 1.85rem !important; 
                            letter-spacing: -0.03em !important;
                            color: #1C1917 !important;
                        }

                        /* Hide header on dashboard page only */
                        .fi-page:has(.owner-dark-banner) .fi-header {
                            display: none !important;
                        }
                        /* Tighten dashboard widget gaps — only target the widget grid, not structural flex */
                        .fi-page:has(.owner-dark-banner) .fi-dashboard-page > section > div > div > .grid { gap: 1rem !important; }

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


                        /* === Premium Cards (exclude dark banners) === */
                        .fi-card:not(:has(.owner-dark-banner)), .fi-section:not(:has(.owner-dark-banner)) {
                            background: rgba(255, 255, 255, 0.92) !important;
                            backdrop-filter: blur(12px) !important;
                            border: 1px solid rgba(231, 229, 228, 0.6) !important;
                            border-radius: 1.5rem !important;
                            box-shadow: 0 10px 30px -10px rgba(28, 25, 23, 0.04) !important;
                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                        }
                        .fi-card:not(:has(.owner-dark-banner)):hover, .fi-section:not(:has(.owner-dark-banner)):hover {
                            box-shadow: 0 15px 40px -10px rgba(28, 25, 23, 0.08) !important;
                        }

                        /* Owner dark banner container — make wrapper transparent */
                        .fi-section:has(.owner-dark-banner),
                        .fi-card:has(.owner-dark-banner),
                        .fi-wi:has(.owner-dark-banner) {
                            background: transparent !important;
                            border: none !important;
                            box-shadow: none !important;
                            padding: 0 !important;
                        }
                        .fi-wi:has(.owner-dark-banner) > div {
                            padding: 0 !important;
                        }

                        /* === Stats Widgets === */
                        .fi-wi-stats-overview-stat {
                            background: rgba(255, 255, 255, 0.95) !important;
                            border: 1px solid rgba(231, 229, 228, 0.6) !important;
                            border-radius: 1.5rem !important;
                            box-shadow: 0 8px 25px -10px rgba(28, 25, 23, 0.03) !important;
                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                        }
                        .fi-wi-stats-overview-stat:hover {
                            transform: translateY(-4px) !important;
                            box-shadow: 0 20px 40px -10px rgba(245, 158, 11, 0.12) !important;
                            border-color: rgba(245, 158, 11, 0.3) !important;
                        }

                        /* === Chart Widgets === */
                        .fi-wi-chart {
                            border-radius: 1.5rem !important;
                        }

                        /* === Topbar === */
                        .fi-topbar { 
                            background: rgba(255, 255, 255, 0.92) !important; 
                            backdrop-filter: blur(12px) !important;
                            border-bottom: 1px solid rgba(231, 229, 228, 0.6) !important; 
                            box-shadow: 0 4px 20px rgba(28, 25, 23, 0.02) !important;
                        }

                        /* === Tables === */
                        .fi-ta-table thead th {
                            font-size: 0.75rem !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.06em !important;
                            font-weight: 800 !important;
                            color: #78716C !important;
                        }
                        .fi-ta-table tbody tr {
                            transition: background-color 0.15s ease !important;
                        }
                        .fi-ta-table tbody tr:hover {
                            background-color: rgba(245, 158, 11, 0.03) !important;
                        }

                        /* === Logout Button === */
                        .sdm-logout-btn {
                            width: 100% !important;
                            display: flex !important;
                            align-items: center !important;
                            gap: 0.75rem !important;
                            padding: 0.75rem 1rem !important;
                            font-size: 0.875rem !important;
                            font-weight: 700 !important;
                            color: #ef4444 !important;
                            background: rgba(239, 68, 68, 0.08) !important;
                            border: 1px solid rgba(239, 68, 68, 0.15) !important;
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
                     </style>
                '),
            )
            ->discoverResources(in: app_path('Filament/Owner/Resources'), for: 'App\\Filament\\Owner\\Resources')
            ->discoverPages(in: app_path('Filament/Owner/Pages'), for: 'App\\Filament\\Owner\\Pages')
            ->pages([
                \App\Filament\Owner\Pages\Dashboard::class,
            ])
            ->navigationGroups([
                'Laporan & Keuangan',
                'Monitoring Bisnis',
                'Manajemen Internal',
            ])
            ->discoverWidgets(in: app_path('Filament/Owner/Widgets'), for: 'App\\Filament\\Owner\\Widgets')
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
                \Filament\View\PanelsRenderHook::TOPBAR_START,
                function (): string {
                    $monthRevenue = \App\Models\Order::where('payment_status', 'paid')
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->sum('total_price');
                    $todayRevenue = \App\Models\Order::where('payment_status', 'paid')
                        ->whereDate('created_at', today())
                        ->sum('total_price');
                    $monthOrders = \App\Models\Order::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count();
                    $todayOrders = \App\Models\Order::whereDate('created_at', today())->count();
                    $totalProducts = \App\Models\Product::count();
                    $lowStock = \App\Models\Product::where('stock', '<=', 5)->where('stock', '>', 0)->count();
                    $outOfStock = \App\Models\Product::where('stock', '<=', 0)->count();
                    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();

                    $items = [
                        ['icon' => '💰', 'label' => 'Pendapatan Bulan Ini', 'value' => 'Rp ' . number_format($monthRevenue, 0, ',', '.'), 'color' => '#F59E0B'],
                        ['icon' => '📊', 'label' => 'Hari Ini', 'value' => 'Rp ' . number_format($todayRevenue, 0, ',', '.'), 'color' => '#34D399'],
                        ['icon' => '🛒', 'label' => 'Transaksi Bulan Ini', 'value' => $monthOrders . ' pesanan', 'color' => '#60A5FA'],
                        ['icon' => '📦', 'label' => 'Pesanan Hari Ini', 'value' => $todayOrders . ' pesanan', 'color' => '#A78BFA'],
                        ['icon' => '🧦', 'label' => 'Total Produk', 'value' => $totalProducts . ' item', 'color' => '#F472B6'],
                        ['icon' => '⚠️', 'label' => 'Stok Menipis', 'value' => $lowStock . ' produk', 'color' => '#FBBF24'],
                        ['icon' => '🔴', 'label' => 'Stok Habis', 'value' => $outOfStock . ' produk', 'color' => '#F87171'],
                        ['icon' => '⏳', 'label' => 'Menunggu Diproses', 'value' => $pendingOrders . ' pesanan', 'color' => '#FB923C'],
                    ];

                    $tickerHtml = '';
                    // Duplicate items for seamless loop
                    foreach ([1, 2] as $loop) {
                        foreach ($items as $item) {
                            $tickerHtml .= '<span style="display:inline-flex; align-items:center; gap:0.5rem; padding:0 1.75rem; white-space:nowrap;">'
                                . '<span style="font-size:0.8rem;">' . $item['icon'] . '</span>'
                                . '<span style="font-size:0.7rem; font-weight:600; color:#78716C; letter-spacing:0.03em;">' . $item['label'] . '</span>'
                                . '<span style="font-size:0.75rem; font-weight:800; color:' . $item['color'] . ';">' . $item['value'] . '</span>'
                                . '</span>'
                                . '<span style="color:rgba(217,119,6,0.25); font-size:0.6rem; padding:0 0.25rem;">◆</span>';
                        }
                    }

                    return '
                        <div class="sdm-owner-ticker" style="flex:1; overflow:hidden; margin:0 1rem; position:relative; height:2rem; display:flex; align-items:center;">
                            <div style="position:absolute; left:0; top:0; bottom:0; width:3rem; background:linear-gradient(to right, rgba(255,255,255,0.95), transparent); z-index:2; pointer-events:none;"></div>
                            <div style="position:absolute; right:0; top:0; bottom:0; width:3rem; background:linear-gradient(to left, rgba(255,255,255,0.95), transparent); z-index:2; pointer-events:none;"></div>
                            <div class="sdm-ticker-track" style="display:inline-flex; align-items:center; animation: sdm-ticker-scroll 45s linear infinite; white-space:nowrap;">
                                ' . $tickerHtml . '
                            </div>
                        </div>
                        <style>
                            @keyframes sdm-ticker-scroll {
                                0% { transform: translateX(0); }
                                100% { transform: translateX(-50%); }
                            }
                            .sdm-owner-ticker:hover .sdm-ticker-track {
                                animation-play-state: paused;
                            }
                        </style>
                    ';
                }
            )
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
