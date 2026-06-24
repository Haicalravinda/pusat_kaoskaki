<!-- Testimonials -->
<section class="py-20 md:py-28 bg-gradient-to-b from-slate-50 to-white overflow-hidden border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-6 md:px-16">
        <div class="text-center mb-16 space-y-3">
            <span
                class="section-label justify-center text-[10px] md:text-xs tracking-[0.25em] text-accent font-extrabold uppercase inline-block bg-accent/5 px-3 py-1.5 rounded-full">Kepuasan
                Pelanggan</span>
            <h2
                class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-800 tracking-tight uppercase font-display leading-tight">
                KATA <span class="text-blue-brand">PELANGGAN KAMI</span>
            </h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @php
                $reviews = [
                    ['text' => 'Kaos kaki nya bagus banget, bahan lembut dan nyaman. Sudah langganan beli di sini untuk stok toko saya. Harga grosirnya paling murah!', 'name' => 'Budi Santoso', 'role' => 'Pemilik Toko Pakaian', 'rating' => 5],
                    ['text' => 'Varian produknya lengkap banget, dari anak-anak sampai dewasa ada semua. Pengiriman cepat dan packing rapi. Recommended!', 'name' => 'Siti Nurhaliza', 'role' => 'Reseller Online', 'rating' => 5],
                    ['text' => 'Saya beli untuk jualan di marketplace, alhamdulillah untung lumayan karena harga dari SDM Pusat Kaos Kaki memang paling bersaing. Kualitasnya oke punya!', 'name' => 'Ahmad Fauzi', 'role' => 'Seller Shopee', 'rating' => 5],
                ];
            @endphp
            @foreach($reviews as $i => $r)
                <div class="card-premium p-6 group hover:-translate-y-1 hover:shadow-lg transition-all duration-300 bg-white border border-slate-200/80 rounded-2xl"
                    style="animation-delay: {{ $i * 0.1 }}s">
                    <div class="flex items-center gap-1 mb-5 text-amber-400">
                        @for($j = 0; $j < $r['rating']; $j++)
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-sm font-light text-slate-500 leading-relaxed mb-6 italic">"{{ $r['text'] }}"</p>
                    <div class="flex items-center gap-3 pt-5 border-t border-slate-100">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center shrink-0">
                            <span class="text-sm font-bold text-blue-brand">{{ substr($r['name'], 0, 1) }}</span>
                        </div>
                        <div>
                            <span class="text-sm font-extrabold text-slate-800 block leading-tight">{{ $r['name'] }}</span>
                            <span class="text-[10px] text-slate-400 mt-0.5 block">{{ $r['role'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>