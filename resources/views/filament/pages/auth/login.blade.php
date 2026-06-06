<x-filament-panels::page.simple>
    <style>
        /* === Premium Clean Vertical Login Styling === */
        [x-cloak] { display: none !important; }

        /* Full-screen Background with ambient overlay */
        .fi-simple-layout {
            background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.75) 0%, rgba(15, 23, 42, 0.85) 100%), url('/login_bg.png') !important;
            background-size: cover !important;
            background-position: center !important;
            min-height: 100vh !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            position: relative !important;
            padding: 1.5rem !important;
        }

        /* Centered Compact Card container */
        .fi-simple-main {
            max-width: 440px !important;
            width: 100% !important;
        }

        .fi-simple-main-card {
            background: rgba(255, 255, 255, 0.94) !important;
            backdrop-filter: blur(20px) !important;
            border: 1px solid rgba(255, 255, 255, 0.6) !important;
            border-radius: 1.5rem !important;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.5) !important;
            padding: 2.5rem !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            color: #1e293b !important;
            width: 100% !important;
        }

        /* Inputs configuration */
        .fi-simple-main-card input {
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
            border-radius: 0.75rem !important;
            padding: 0.75rem 1rem !important;
            font-size: 0.9rem !important;
            transition: all 0.2s ease !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02) !important;
        }
        .fi-simple-main-card input:focus {
            border-color: #f59e0b !important;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15) !important;
        }

        /* Submit Button */
        .fi-simple-main-card button[type="submit"] {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
            border: none !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-size: 0.75rem;
            border-radius: 0.75rem !important;
            padding: 0.85rem 1.5rem !important;
            box-shadow: 0 4px 15px rgba(217, 119, 6, 0.25) !important;
            transition: all 0.2s ease !important;
            width: 100% !important;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 1rem;
        }
        .fi-simple-main-card button[type="submit"]:hover {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%) !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 6px 18px rgba(217, 119, 6, 0.3) !important;
        }

        /* Label Styles */
        .fi-simple-main-card label {
            color: #475569 !important;
            font-weight: 700 !important;
            font-size: 0.825rem !important;
            margin-bottom: 0.25rem !important;
        }

        /* Premium Tab Selector */
        .premium-tab-container {
            display: flex;
            background: #e2e8f0;
            border: 1px solid #cbd5e1;
            padding: 0.25rem;
            border-radius: 0.85rem;
        }
        .premium-tab-btn {
            flex: 1;
            padding: 0.6rem 0.85rem;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-radius: 0.65rem;
            transition: all 0.25s ease;
        }

        /* Info box */
        .premium-infobox {
            border-radius: 0.85rem;
            padding: 1rem 1.25rem;
            font-size: 0.725rem;
            line-height: 1.55;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div x-data="{ activeTab: 'staff' }" class="space-y-6">
        <!-- Logo and Heading -->
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-500 shadow-md mb-1">
                <span class="text-2xl">🧦</span>
            </div>
            <h2 class="text-xl font-black tracking-tight text-slate-800 uppercase font-display" style="line-height: 1.1;">
                SDM Pusat Kaos Kaki
            </h2>
            <p class="text-[11px] text-slate-400 font-bold tracking-wide">Portal Internal & Pemilik</p>
        </div>

        <!-- Switcher Tabs -->
        <div class="premium-tab-container">
            <button 
                type="button"
                @click="activeTab = 'staff'" 
                class="premium-tab-btn"
                :style="activeTab === 'staff' ? 'background:#3b82f6; color:#ffffff; box-shadow:0 3px 8px rgba(59,130,246,0.25);' : 'color:#64748b;'"
            >
                Staff Admin
            </button>
            <button 
                type="button"
                @click="activeTab = 'owner'" 
                class="premium-tab-btn"
                :style="activeTab === 'owner' ? 'background:#f59e0b; color:#ffffff; box-shadow:0 3px 8px rgba(245,158,11,0.25);' : 'color:#64748b;'"
            >
                Owner (Bos)
            </button>
        </div>

        <!-- Info Boxes -->
        <div>
            <div x-show="activeTab === 'staff'" class="premium-infobox" style="background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af;">
                <p style="font-weight:900; text-transform:uppercase; letter-spacing:0.1em; font-size:0.6rem; color:#2563eb; margin-bottom:0.2rem;">Staff Admin Portal</p>
                <p style="margin:0; font-weight:400;">Akses dashboard admin untuk mengelola stok kaos kaki, edit produk, kelola kategori, serta konfirmasi transaksi pesanan.</p>
            </div>

            <div x-show="activeTab === 'owner'" class="premium-infobox" style="background:#fffbeb; border:1px solid #fde68a; color:#854d0e;" x-cloak>
                <p style="font-weight:900; text-transform:uppercase; letter-spacing:0.1em; font-size:0.6rem; color:#d97706; margin-bottom:0.2rem;">Owner Portal (Bos)</p>
                <p style="margin:0; font-weight:400;">Pantau grafik pendapatan real-time, sisa aset stok produk, serta manajemen akun karyawan.</p>
            </div>
        </div>

        <!-- Core Login Form -->
        <x-filament-panels::form wire:submit="authenticate" class="space-y-4">
            <div class="space-y-4">
                {{ $this->form }}
            </div>

            <x-filament-panels::form.actions
                :actions="$this->getCachedFormActions()"
                :full-width="$this->hasFullWidthFormActions()"
            />
        </x-filament-panels::form>
    </div>
</x-filament-panels::page.simple>
