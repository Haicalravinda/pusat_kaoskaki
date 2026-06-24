<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center overflow-hidden pt-28 pb-20 bg-slate-950">
    <!-- Background Image with Double Overlay for Perfect Text Contrast -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/landing_socks_banner.png') }}"
            class="w-full h-full object-cover opacity-25 scale-100" alt="SDM Pusat Kaos Kaki Premium Socks Background">
        <!-- Bright primary-tinted dark gradient for maximum professionalism and text visibility -->
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/90 to-slate-950/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-slate-950/20"></div>
    </div>

    <!-- Decorative Bright Light Orbs -->
    <div
        class="absolute top-20 right-10 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl animate-pulse-soft hidden lg:block">
    </div>
    <div class="absolute bottom-20 left-1/3 w-64 h-64 bg-emerald-500/5 rounded-full blur-3xl animate-pulse-soft hidden lg:block"
        style="animation-delay: 2s"></div>

    <div class="max-w-7xl mx-auto w-full px-6 md:px-16 relative z-20 grid lg:grid-cols-12 gap-16 items-center">
        <!-- Left Side: Copywriting & Actions -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Label -->
            <div class="overflow-hidden">
                <span
                    class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest reveal-text shadow-md">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-ping"></span>
                    Distributor Utama Kaos Kaki
                </span>
            </div>

            <!-- Standard, Clean & Professional Typography -->
            <h1
                class="text-4xl sm:text-5xl md:text-6xl font-black text-white leading-tight tracking-tight stagger-text font-display">
                Pusat <span class="text-blue-500">Kaos Kaki</span><br>
                <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-[#00C9FF] to-white font-extrabold uppercase text-3xl sm:text-4xl md:text-5xl">SDM
                    Pusat Kaos Kaki</span>
            </h1>

            <p class="text-xs sm:text-sm md:text-base text-slate-300 font-light leading-relaxed max-w-xl reveal-up">
                Menyuplai berbagai macam kaos kaki terkomputerisasi premium untuk sekolah, olahraga, dan retail langsung
                dari pabrik dengan harga grosir termurah di Indonesia.
            </p>

            <!-- Call to Actions -->
            <div class="flex flex-wrap items-center gap-4 pt-4 reveal-up">
                <a wire:navigate href="{{ route('products') }}"
                    class="btn-primary !px-8 !py-3.5 text-[10px] md:text-xs font-bold shadow-lg shadow-blue-500/20 hover:-translate-y-0.5 transition-all inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    Katalog Produk
                </a>
                <a href="https://wa.me/6281234567890" target="_blank"
                    class="btn-whatsapp !px-8 !py-3.5 text-[10px] md:text-xs font-bold shadow-lg shadow-[#25D366]/20 hover:-translate-y-0.5 transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                        <path
                            d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.03L.789 23.654l4.768-1.449A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75c-2.156 0-4.154-.675-5.803-1.823l-.416-.27-2.828.86.876-2.737-.296-.44A9.72 9.72 0 012.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75z" />
                    </svg>
                    Hubungi WhatsApp
                </a>
            </div>

            <!-- Stats Row with Clean Backdrop Glass -->
            <div class="flex flex-wrap items-center gap-6 pt-10 reveal-up">
                <div
                    class="bg-white/5 backdrop-blur-md px-5 py-3 rounded-xl border border-white/10 flex items-center gap-3">
                    <span class="text-3xl font-extrabold text-white font-display">500+</span>
                    <span
                        class="text-[9px] font-bold text-slate-300 uppercase tracking-wider leading-snug">Varian<br>Kaos
                        Kaki</span>
                </div>
                <div
                    class="bg-white/5 backdrop-blur-md px-5 py-3 rounded-xl border border-white/10 flex items-center gap-3">
                    <span class="text-3xl font-extrabold text-white font-display">10K+</span>
                    <span
                        class="text-[9px] font-bold text-slate-300 uppercase tracking-wider leading-snug">Mitra<br>Puas</span>
                </div>
                <div
                    class="bg-white/5 backdrop-blur-md px-5 py-3 rounded-xl border border-white/10 flex items-center gap-3">
                    <span class="text-3xl font-extrabold text-[#00C9FF] font-display">No.1</span>
                    <span
                        class="text-[9px] font-bold text-slate-300 uppercase tracking-wider leading-snug">Pilihan<br>Distributor</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Beautiful Framed Hero Image Showcase -->
        <div class="lg:col-span-5 relative hidden lg:block reveal-up">
            <!-- Glowing background aura -->
            <div class="absolute -inset-4 bg-blue-500/15 rounded-[3.5rem] blur-2xl"></div>

            <div
                class="relative rounded-[2.5rem] border border-white/10 overflow-hidden shadow-2xl bg-slate-900/60 p-2 hover:scale-102 transition-transform duration-500">
                <img src="{{ asset('images/socks_showcase_square.png') }}"
                    class="w-full aspect-square rounded-[2rem] object-cover shadow-lg"
                    alt="SDM Pusat Kaos Kaki Premium Showcase">
            </div>
        </div>
    </div>
</section>