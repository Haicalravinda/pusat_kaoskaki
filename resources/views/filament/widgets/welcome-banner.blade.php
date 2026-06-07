<x-filament-widgets::widget>
    <div class="sdm-dark-banner" style="position:relative; overflow:hidden; border-radius:1.75rem; background:linear-gradient(135deg, #070B19 0%, #101B37 50%, #070B19 100%); border:1px solid rgba(0,201,255,0.15); box-shadow:0 25px 60px rgba(7,11,25,0.4);">
        {{-- Animated Ambient Background Light --}}
        <div style="position:absolute; inset:0; z-index:0;">
            <div style="position:absolute; top:-40%; left:-10%; width:70%; height:220%; background:linear-gradient(to right, rgba(25,118,210,0.18), transparent); filter:blur(80px); border-radius:50%; transform:rotate(15deg);"></div>
            <div style="position:absolute; bottom:-40%; right:-10%; width:60%; height:200%; background:linear-gradient(to left, rgba(0,201,255,0.12), transparent); filter:blur(80px); border-radius:50%; transform:rotate(-15deg);"></div>
        </div>
        {{-- Pattern --}}
        <div style="position:absolute; inset:0; z-index:0; opacity:0.03; background-image:url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNmZmYiLz48L3N2Zz4=');"></div>

        <div style="position:relative; z-index:10; padding:3.5rem 4rem; display:flex; flex-direction:row; justify-content:space-between; align-items:center; gap:3rem;">
            {{-- Left Side: Text and Grid Stats --}}
            <div style="flex:1;">
                {{-- Status Badge Row with Live Clock --}}
                <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:1.25rem; margin-bottom:2rem; width:100%;">
                    <div style="display:inline-flex; align-items:center; gap:0.6rem; padding:0.5rem 1.25rem; border-radius:9999px; background:rgba(0,201,255,0.1); border:1px solid rgba(0,201,255,0.2);">
                        <span style="position:relative; display:inline-flex; width:0.55rem; height:0.55rem;">
                            <span style="position:absolute; display:inline-flex; width:100%; height:100%; border-radius:9999px; background:#00C9FF; opacity:0.75; animation:ping 1.2s cubic-bezier(0,0,0.2,1) infinite;"></span>
                            <span style="position:relative; display:inline-flex; border-radius:9999px; width:0.55rem; height:0.55rem; background:#00C9FF;"></span>
                        </span>
                        <span style="font-size:0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:0.22em; color:rgba(147,197,253,0.95);">SDM Pusat Kaos Kaki • Sistem Manajemen Terpadu</span>
                    </div>
                    <span x-data="{
                        time: '--:--:-- WIB',
                        updateClock() {
                            const now = new Date();
                            const options = {
                                timeZone: 'Asia/Jakarta',
                                weekday: 'long',
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit',
                                hour12: false
                            };
                            try {
                                const formatter = new Intl.DateTimeFormat('id-ID', options);
                                let formatted = formatter.format(now).replace(/pukul\s/g, '').replace(/,/g, '');
                                this.time = formatted + ' WIB';
                            } catch (e) {
                                console.error(e);
                            }
                        }
                    }"
                    x-init="updateClock(); setInterval(() => updateClock(), 1000)"
                    x-text="time"
                    style="font-size:0.9rem; font-weight:800; color:#00C9FF; letter-spacing:0.02em;">
                        --:--:-- WIB
                    </span>
                </div>

                {{-- Heading --}}
                <div style="margin-bottom:3rem;">
                    <h1 style="font-size:3rem; font-weight:900; color:#ffffff; line-height:1.2; margin:0 0 1rem 0; letter-spacing:-0.03em;">
                        Selamat Datang, <span style="color:#00C9FF; background: linear-gradient(to right, #00C9FF, #92FE9D); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Tim Administrator</span> 👋
                    </h1>
                    <p style="color:#94A3B8; font-size:1.1rem; font-weight:300; line-height:1.7; max-width:800px; margin:0;">
                        Pantau kinerja bisnis Anda hari ini. Kelola inventaris, kelola pengiriman, dan pastikan kepuasan setiap pelanggan setia SDM Pusat Kaos Kaki.
                    </p>
                </div>

                {{-- Stats Grid --}}
                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:1.5rem;">
                    {{-- Total Produk --}}
                    <div style="padding:1.25rem 1.5rem; background:linear-gradient(135deg, rgba(25,118,210,0.15), rgba(25,118,210,0.05)); border:1px solid rgba(25,118,210,0.2); border-radius:1.25rem; display:flex; flex-direction:column; justify-content:center;">
                        <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.4rem;">
                            <div style="padding:0.35rem; background:rgba(25,118,210,0.2); border-radius:0.5rem; display:flex; align-items:center; justify-content:center; color:#60a5fa;">
                                <svg style="width:1rem; height:1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <span style="font-size:0.65rem; color:#93c5fd; text-transform:uppercase; letter-spacing:0.12em; font-weight:700;">Total Produk</span>
                        </div>
                        <p style="font-size:2.25rem; font-weight:900; color:#ffffff; margin:0; line-height:1.2;">{{ \App\Models\Product::count() }}</p>
                    </div>

                    {{-- Kategori --}}
                    <div style="padding:1.25rem 1.5rem; background:linear-gradient(135deg, rgba(139,92,246,0.15), rgba(139,92,246,0.05)); border:1px solid rgba(139,92,246,0.2); border-radius:1.25rem; display:flex; flex-direction:column; justify-content:center;">
                        <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.4rem;">
                            <div style="padding:0.35rem; background:rgba(139,92,246,0.2); border-radius:0.5rem; display:flex; align-items:center; justify-content:center; color:#c4b5fd;">
                                <svg style="width:1rem; height:1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            </div>
                            <span style="font-size:0.65rem; color:#ddd6fe; text-transform:uppercase; letter-spacing:0.12em; font-weight:700;">Kategori</span>
                        </div>
                        <p style="font-size:2.25rem; font-weight:900; color:#ffffff; margin:0; line-height:1.2;">{{ \App\Models\Category::count() }}</p>
                    </div>

                    {{-- Pesanan Aktif --}}
                    <div style="padding:1.25rem 1.5rem; background:linear-gradient(135deg, rgba(16,185,129,0.15), rgba(16,185,129,0.05)); border:1px solid rgba(16,185,129,0.2); border-radius:1.25rem; display:flex; flex-direction:column; justify-content:center;">
                        <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.4rem;">
                            <div style="padding:0.35rem; background:rgba(16,185,129,0.2); border-radius:0.5rem; display:flex; align-items:center; justify-content:center; color:#34d399;">
                                <svg style="width:1rem; height:1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </div>
                            <span style="font-size:0.65rem; color:#a7f3d0; text-transform:uppercase; letter-spacing:0.12em; font-weight:700;">Pesanan Aktif</span>
                        </div>
                        <p style="font-size:2.25rem; font-weight:900; color:#ffffff; margin:0; line-height:1.2;">{{ \App\Models\Order::whereNotIn('status', ['completed', 'cancelled'])->count() }}</p>
                    </div>
                </div>
            </div>

            {{-- Right Side: Beautiful Logo/Branding Avatar --}}
            <div class="hidden-mobile" style="display:flex; justify-content:center; align-items:center; width:260px; height:260px; position:relative;">
                {{-- Glow --}}
                <div style="position:absolute; inset:0; background:radial-gradient(circle, rgba(0,201,255,0.3) 0%, transparent 70%); filter:blur(25px); animation:pulse 3s infinite;"></div>
                {{-- Glass circle --}}
                <div style="position:relative; width:200px; height:200px; background:rgba(255,255,255,0.06); backdrop-filter:blur(15px); border:1px solid rgba(255,255,255,0.15); border-radius:3rem; box-shadow:0 25px 50px rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center; transform:rotate(4deg);">
                    @if(file_exists(public_path('images/logo_sdm.png')))
                        <img src="{{ asset('images/logo_sdm.png') }}" style="width:130px; height:130px; object-fit:contain; filter:drop-shadow(0 15px 20px rgba(0,0,0,0.5));" alt="Logo">
                    @else
                        <svg style="width:90px; height:90px; color:rgba(255,255,255,0.85);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes ping {
            75%, 100% { transform: scale(2.2); opacity: 0; }
        }
        @keyframes pulse {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.1); }
        }
        @media (max-width: 1024px) {
            .sdm-dark-banner div[style*="grid-template-columns:repeat(3"] {
                grid-template-columns: 1fr !important;
            }
            .hidden-mobile {
                display: none !important;
            }
            .sdm-dark-banner div[style*="display:flex; flex-direction:row"] {
                flex-direction: column !important;
                padding: 2rem !important;
            }
        }
    </style>


</x-filament-widgets::widget>
