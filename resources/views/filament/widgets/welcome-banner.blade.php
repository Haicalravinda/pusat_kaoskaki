<x-filament-widgets::widget>
    <div class="relative overflow-hidden sdm-dark-banner bg-[#0A1128] rounded-3xl shadow-[0_20px_50px_rgba(10,_17,_40,_0.5)] border border-white/10 group transition-all duration-700 hover:shadow-[0_20px_60px_rgba(25,_118,_210,_0.4)]">
        <!-- Animated Background Gradients -->
        <div class="absolute inset-0 z-0">
            <div class="absolute top-[-20%] left-[-10%] w-[50%] h-[150%] bg-gradient-to-r from-[#1976D2]/40 to-transparent blur-3xl rounded-full rotate-12 transform group-hover:rotate-45 transition-transform duration-1000 ease-in-out"></div>
            <div class="absolute bottom-[-20%] right-[-10%] w-[50%] h-[150%] bg-gradient-to-l from-[#00C9FF]/30 to-transparent blur-3xl rounded-full -rotate-12 transform group-hover:-rotate-45 transition-transform duration-1000 ease-in-out"></div>
        </div>
        
        <!-- Subtle Pattern Overlay -->
        <div class="absolute inset-0 z-0 opacity-[0.03] bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNmZmYiLz48L3N2Zz4=')]"></div>
        
        <div class="relative flex flex-col md:flex-row items-center p-8 md:p-14 gap-10 z-10">
            <!-- Text Content -->
            <div class="flex-1 text-center md:text-left">
                <!-- Status Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 backdrop-blur-xl mb-6 shadow-inner transition-transform hover:scale-105">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.8)]"></span>
                    </span>
                    <span class="text-[11px] font-black uppercase tracking-[0.25em] text-blue-100/90">SDM & NGR • Sistem Manajemen Terpadu</span>
                </div>
                
                <!-- Main Heading -->
                <h1 class="text-4xl md:text-5xl font-black text-white leading-tight mb-5 tracking-tight drop-shadow-lg">
                    Selamat Datang,<br/> 
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#00C9FF] to-[#92FE9D] animate-gradient-x">Tim Administrator</span> 👋
                </h1>
                
                <p class="text-blue-100/70 text-sm md:text-base font-light leading-relaxed max-w-xl mb-8">
                    Pantau kinerja bisnis Anda hari ini. Kelola inventaris, kelola pengiriman, dan pastikan kepuasan setiap pelanggan setia SDM & NGR.
                </p>

                <!-- Stats Grid -->
                <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                    <div class="group/stat px-6 py-4 bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl backdrop-blur-xl hover:bg-white/20 transition-all duration-300">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="p-2 bg-blue-500/20 rounded-lg text-blue-400 group-hover/stat:bg-blue-500 group-hover/stat:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <p class="text-[10px] text-blue-200 uppercase tracking-widest font-bold">Total Produk</p>
                        </div>
                        <p class="text-3xl font-black text-white ml-1">{{ \App\Models\Product::count() }}</p>
                    </div>

                    <div class="group/stat px-6 py-4 bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl backdrop-blur-xl hover:bg-white/20 transition-all duration-300">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="p-2 bg-purple-500/20 rounded-lg text-purple-400 group-hover/stat:bg-purple-500 group-hover/stat:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            </div>
                            <p class="text-[10px] text-purple-200 uppercase tracking-widest font-bold">Kategori</p>
                        </div>
                        <p class="text-3xl font-black text-white ml-1">{{ \App\Models\Category::count() }}</p>
                    </div>

                    <div class="group/stat px-6 py-4 bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2xl backdrop-blur-xl hover:bg-white/20 transition-all duration-300">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="p-2 bg-emerald-500/20 rounded-lg text-emerald-400 group-hover/stat:bg-emerald-500 group-hover/stat:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </div>
                            <p class="text-[10px] text-emerald-200 uppercase tracking-widest font-bold">Pesanan Aktif</p>
                        </div>
                        <p class="text-3xl font-black text-white ml-1">{{ \App\Models\Order::whereNotIn('status', ['completed', 'cancelled'])->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Visual Decor (Right Side Logo/Avatar) -->
            <div class="hidden lg:flex w-1/3 justify-center items-center">
                <div class="relative w-48 h-48 group-hover:scale-105 transition-transform duration-700">
                    <!-- Outer glowing ring -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-[#00C9FF] to-[#92FE9D] rounded-full blur-2xl opacity-40 group-hover:opacity-70 transition-opacity duration-700 animate-pulse"></div>
                    <!-- Inner glass circle -->
                    <div class="absolute inset-2 bg-white/10 backdrop-blur-xl border border-white/20 rounded-[2rem] shadow-2xl flex items-center justify-center transform rotate-3 hover:rotate-0 transition-transform duration-500">
                        @if(file_exists(public_path('images/logo_sdm_ngr.png')))
                            <img src="{{ asset('images/logo_sdm_ngr.png') }}" class="w-28 h-28 object-contain rounded-xl drop-shadow-xl" alt="SDM & NGR Logo">
                        @else
                            <!-- Fallback Icon if logo missing -->
                            <svg class="w-24 h-24 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
