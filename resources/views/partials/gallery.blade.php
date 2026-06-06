<!-- Gallery Section -->
<section id="gallery" class="py-20 md:py-28 bg-gradient-to-b from-white to-slate-50 relative overflow-hidden">
    <div class="absolute top-1/4 right-0 w-80 h-80 bg-blue-light/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-1/4 left-0 w-96 h-96 bg-accent/5 rounded-full blur-3xl -translate-x-1/2"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-16">
        <div class="text-center mb-16 space-y-3">
            <span class="section-label justify-center text-[10px] md:text-xs tracking-[0.25em] text-accent font-extrabold uppercase inline-block bg-accent/5 px-3 py-1.5 rounded-full">Dokumentasi Usaha</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-800 tracking-tight uppercase font-display leading-tight">
                GALERI <span class="text-blue-brand">TOKO KAMI</span>
            </h2>
            <p class="text-sm md:text-base text-slate-500 font-light max-w-xl mx-auto leading-relaxed">
                Suasana gudang pusat, rak display produk, dan penampakan depan toko grosir kaos kaki SDM Pusat Kaos Kaki.
            </p>
        </div>
        
        <!-- Gallery Grid with Polished Frames -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-5">
            <!-- Large Image (Front Store) -->
            <div class="col-span-2 row-span-2 rounded-3xl overflow-hidden reveal-up group relative shadow-md border-[3px] border-white hover:shadow-xl transition-all duration-500">
                <img src="{{ asset('images/halaman_Depan.png') }}" width="600" height="450" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="SDM Pusat Kaos Kaki Storefront">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <span class="text-[8px] font-bold uppercase tracking-wider bg-accent text-white px-2 py-0.5 rounded-md inline-block mb-2">Tampak Depan</span>
                    <h4 class="text-xl md:text-2xl font-black text-white font-display uppercase tracking-tight leading-none">Distributor Pusat</h4>
                    <p class="text-xs text-slate-300 mt-1.5 font-light">Perum Taman Walet, Pasar Kemis, Tangerang</p>
                </div>
            </div>
            
            <!-- Small Images (Inside Warehouses) -->
            <div class="aspect-square rounded-3xl overflow-hidden reveal-up group relative shadow-md border-[3px] border-white hover:shadow-xl transition-all duration-500">
                <img src="{{ asset('images/dalam1.png') }}" width="300" height="300" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Gudang Kaos Kaki">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent opacity-70 group-hover:opacity-90 transition-opacity duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-4">
                    <span class="text-[8px] font-bold uppercase tracking-wider bg-blue-brand text-white px-2 py-0.5 rounded-md inline-block mb-1.5">Gudang</span>
                    <h4 class="text-sm font-bold text-white font-display uppercase leading-tight">Suplai Melimpah</h4>
                </div>
            </div>
            
            <div class="aspect-square rounded-3xl overflow-hidden reveal-up group relative shadow-md border-[3px] border-white hover:shadow-xl transition-all duration-500" style="animation-delay: 0.1s">
                <img src="{{ asset('images/dalam2.png') }}" width="300" height="300" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Rak Kaos Kaki">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent opacity-70 group-hover:opacity-90 transition-opacity duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-4">
                    <span class="text-[8px] font-bold uppercase tracking-wider bg-blue-brand text-white px-2 py-0.5 rounded-md inline-block mb-1.5">Display</span>
                    <h4 class="text-sm font-bold text-white font-display uppercase leading-tight">Rak Toko</h4>
                </div>
            </div>
            
            <div class="col-span-2 aspect-[2/1] rounded-3xl overflow-hidden reveal-up group relative shadow-md border-[3px] border-white hover:shadow-xl transition-all duration-500" style="animation-delay: 0.15s">
                <img src="{{ asset('images/dalam3.png') }}" width="600" height="300" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Display Kaos Kaki SDM Pusat Kaos Kaki">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent opacity-70 group-hover:opacity-90 transition-opacity duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-5">
                    <span class="text-[8px] font-bold uppercase tracking-wider bg-emerald-600 text-white px-2 py-0.5 rounded-md inline-block mb-1.5">Koleksi</span>
                    <h4 class="text-base md:text-lg font-bold text-white font-display uppercase leading-tight">Varian Terlengkap</h4>
                    <p class="text-[10px] text-slate-300 mt-1 font-light">Tersedia kaos kaki sekolah, olahraga, dan anak.</p>
                </div>
            </div>
        </div>
    </div>
</section>
