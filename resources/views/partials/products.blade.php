@php
    $activeCategorySlugs = $products->pluck('category.slug')->unique()->filter()->values()->toArray();
@endphp

<!-- Products Section -->
<section id="products" x-data="{ selectedCategory: 'all', activeSlugs: {{ json_encode($activeCategorySlugs) }} }"
    class="py-20 md:py-28 bg-gradient-to-b from-slate-50 to-white overflow-hidden">
    <div class="px-6 md:px-16 mb-12 md:mb-16">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div class="space-y-3">
                <span
                    class="inline-block text-[10px] md:text-xs font-bold tracking-[0.25em] text-blue-brand uppercase bg-blue-50 px-3 py-1.5 rounded-full">Katalog
                    Grosir</span>
                <h2
                    class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-800 tracking-tight uppercase font-display leading-tight">
                    PRODUK <span class="text-blue-brand block md:inline">KAOS KAKI</span>
                </h2>
            </div>
            <a href="https://wa.me/6281234567890?text=Halo%20SDM%20%26%20NGR,%20saya%20ingin%20melihat%20katalog%20lengkap%20kaos%20kaki"
                target="_blank"
                class="inline-flex items-center gap-3 group self-start md:self-auto bg-white px-5 py-3 rounded-xl border border-slate-200 shadow-sm hover:shadow hover:border-blue-brand transition-all">
                <span
                    class="text-[10px] font-bold uppercase tracking-wider text-slate-500 group-hover:text-blue-brand transition-colors">Semua
                    Katalog</span>
                <span
                    class="w-8 h-8 rounded-lg bg-blue-50 text-blue-brand flex items-center justify-center group-hover:bg-blue-brand group-hover:text-white transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                    </svg>
                </span>
            </a>
        </div>
    </div>

    <!-- Category Filter Tabs -->
    <div class="max-w-7xl mx-auto px-6 md:px-16 mb-12">
        <div class="flex flex-wrap items-center justify-center md:justify-start gap-2.5">
            <button @click="selectedCategory = 'all'"
                class="px-5 py-2.5 rounded-xl text-[10px] md:text-xs font-bold uppercase tracking-wider transition-all duration-300 border active:scale-95 cursor-pointer"
                :class="selectedCategory === 'all' 
                    ? 'bg-blue-brand text-white border-blue-brand shadow-lg shadow-blue-brand/20 scale-[1.02]' 
                    : 'bg-white text-slate-600 border-slate-200/80 hover:border-blue-brand hover:text-blue-brand'">
                Semua Kategori
            </button>
            @foreach($categories as $category)
                <button @click="selectedCategory = '{{ $category->slug }}'"
                    class="px-5 py-2.5 rounded-xl text-[10px] md:text-xs font-bold uppercase tracking-wider transition-all duration-300 border active:scale-95 cursor-pointer"
                    :class="selectedCategory === '{{ $category->slug }}' 
                            ? 'bg-blue-brand text-white border-blue-brand shadow-lg shadow-blue-brand/20 scale-[1.02]' 
                            : 'bg-white text-slate-600 border-slate-200/80 hover:border-blue-brand hover:text-blue-brand'">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Product Grid -->
    <div class="max-w-7xl mx-auto px-6 md:px-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($products as $i => $product)
                <div x-show="selectedCategory === 'all' || selectedCategory === '{{ $product->category->slug ?? '' }}'"
                    x-transition.duration.300ms
                    class="card-product group border border-slate-200/60 bg-white rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(15,23,42,0.02)] hover:shadow-[0_12px_30px_rgba(15,23,42,0.06)] hover:-translate-y-1 transition-all duration-300 flex flex-col h-full"
                    style="animation-delay: {{ $i * 0.08 }}s">
                    <!-- Product Image -->
                    <div class="relative h-52 overflow-hidden bg-slate-50 border-b border-slate-100 flex-shrink-0">
                        @if($product->image)
                            <!-- For external URLs (Unsplash) or local storage -->
                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}" width="300" height="208" loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300 bg-slate-50/50">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4">
                            <span
                                class="text-[9px] font-extrabold uppercase tracking-wider bg-primary/95 text-white px-3 py-1 rounded-lg border border-white/10 backdrop-blur-md shadow-sm">{{ $product->category->name ?? 'Kaos Kaki' }}</span>
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-grow justify-between">
                        <!-- Info -->
                        <div class="space-y-2">
                            <h3
                                class="text-base font-bold text-slate-800 font-display tracking-tight leading-snug group-hover:text-blue-brand transition-colors line-clamp-2">
                                {{ $product->name }}</h3>
                            <p class="text-xs text-slate-500 font-normal leading-relaxed line-clamp-2">
                                {{ $product->description }}</p>
                        </div>

                        <!-- Meta Price & Button -->
                        <div class="mt-6 pt-5 border-t border-slate-100/80 space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Harga
                                    Grosir</span>
                                <span class="text-base font-black text-slate-950 font-display">Rp
                                    {{ number_format($product->price, 0, ',', '.') }}<span
                                        class="text-xs font-normal text-slate-400">/pcs</span></span>
                            </div>

                            @if($product->size)
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Ukuran</span>
                                <div class="flex flex-wrap gap-1 justify-end max-w-[60%]">
                                    @php
                                        $sizes = [];
                                        $decoded = json_decode($product->size, true);
                                        if (is_array($decoded)) {
                                            $sizes = array_map('trim', $decoded);
                                        } else {
                                            if (str_contains($product->size, ',')) {
                                                $sizes = array_map('trim', explode(',', $product->size));
                                            } else if (str_contains($product->size, '/')) {
                                                $sizes = array_map('trim', explode('/', $product->size));
                                            } else if (str_contains($product->size, '|')) {
                                                $sizes = array_map('trim', explode('|', $product->size));
                                            } else {
                                                $sizes = [trim($product->size)];
                                            }
                                        }
                                        $sizes = array_filter($sizes);
                                    @endphp
                                    @foreach(array_slice($sizes, 0, 3) as $sz)
                                        <span class="text-[9px] font-black text-slate-500 bg-slate-100 px-2 py-0.5 rounded">{{ $sz }}</span>
                                    @endforeach
                                    @if(count($sizes) > 3)
                                        <span class="text-[9px] font-bold text-slate-400 px-1 py-0.5">+{{ count($sizes) - 3 }}</span>
                                    @endif
                                </div>
                            </div>
                            @endif

                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Stok
                                    Tersedia</span>
                                @if($product->stock > 0)
                                    <span
                                        class="font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded-md border border-slate-200/60">{{ $product->stock }}
                                        {{ $product->stock_unit }}</span>
                                @else
                                    <span
                                        class="font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded-md border border-red-100">Habis</span>
                                @endif
                            </div>

                            <!-- CTA Button -->
                            @if($product->stock > 0)
                                <a href="{{ route('checkout.show', $product->id) }}"
                                    class="w-full flex items-center justify-center gap-2 bg-blue-brand hover:bg-blue-brand/90 hover:shadow-lg hover:shadow-blue-brand/20 active:scale-98 text-white py-3 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-200">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                    Pesan Sekarang
                                </a>
                            @else
                                <button disabled
                                    class="w-full flex items-center justify-center gap-2 bg-slate-200 text-slate-400 py-3 rounded-xl text-xs font-bold uppercase tracking-wider cursor-not-allowed">
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 space-y-4">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto text-slate-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <p class="text-sm text-slate-500 font-medium">Belum ada produk kaos kaki yang tersedia saat ini.</p>
                </div>
            @endforelse

            <!-- No Products Found in Category Fallback -->
            <div x-show="selectedCategory !== 'all' && !activeSlugs.includes(selectedCategory)" x-cloak
                class="col-span-full text-center py-16 space-y-4">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto text-slate-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <p class="text-sm text-slate-500 font-medium">Belum ada produk kaos kaki di kategori ini.</p>
            </div>
        </div>
    </div>

    <!-- Promo Banner -->
    <div class="max-w-7xl mx-auto px-6 md:px-16 mt-16 md:mt-20">
        <div
            class="bg-gradient-to-r from-red-600 via-rose-500 to-red-600 rounded-3xl p-8 md:p-12 relative overflow-hidden shadow-lg shadow-red-600/10">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 right-0 w-80 h-80 bg-white rounded-full -translate-y-1/2 translate-x-1/2">
                </div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-white rounded-full translate-y-1/2 -translate-x-1/2">
                </div>
            </div>
            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="text-center lg:text-left space-y-3">
                    <span
                        class="text-[10px] font-bold tracking-[0.3em] text-white uppercase bg-white/20 px-3 py-1 rounded-full inline-block">Promo
                        Grosir</span>
                    <h3
                        class="text-3xl md:text-4xl font-extrabold text-white font-display uppercase tracking-tight leading-tight">
                        Beli 12 Pcs<br><span class="text-amber-300">Gratis 1 Pcs!</span></h3>
                    <p class="text-sm text-white/80 font-light max-w-lg">Promo bundling besar-besaran untuk agen dan
                        reseller. Berlaku kelipatan untuk semua jenis produk kaos kaki.</p>
                </div>
                <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20info%20promo%20beli%2012%20pcs%20gratis%201%20pcs"
                    target="_blank"
                    class="bg-white text-red-600 hover:bg-slate-900 hover:text-white px-8 py-4 rounded-xl font-bold text-[11px] uppercase tracking-wider transition-all hover:-translate-y-1 shadow-lg shrink-0 inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                    </svg>
                    Klaim Promo
                </a>
            </div>
        </div>
    </div>
</section>