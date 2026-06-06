<!-- Contact & Location Section -->
<section id="contact" class="py-20 md:py-28 bg-white border-t border-slate-100 relative overflow-hidden">
    <div class="absolute top-10 right-0 w-80 h-80 bg-blue-500/5 rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-6 md:px-16 grid lg:grid-cols-12 gap-12 lg:gap-16 items-center">
        <!-- Info Details (Col span 7) -->
        <div class="lg:col-span-7 space-y-10">
            <div class="space-y-3">
                <span class="inline-block section-label text-[10px] md:text-xs tracking-[0.25em] text-accent font-extrabold bg-accent/5 px-3 py-1.5 rounded-full">Hubungi Kami</span>
                <h2 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-slate-800 tracking-tight uppercase font-display leading-tight">
                    SDM Pusat Kaos Kaki <br><span class="text-blue-brand">Pusat Kaos Kaki</span>
                </h2>
            </div>
            
            <div class="grid sm:grid-cols-2 gap-6 text-left">
                <!-- Address -->
                <div class="flex gap-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-brand rounded-xl flex items-center justify-center shrink-0 shadow-sm border border-blue-100">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-slate-800 mb-1">Toko Pusat & Gudang Utama</h4>
                        <p class="text-xs text-slate-500 leading-relaxed font-light">
                            Perum Taman Walet, Sindangsari, Pasar Kemis, Tangerang, Banten
                        </p>
                    </div>
                </div>

                <!-- WhatsApp -->
                <div class="flex gap-4">
                    <div class="w-12 h-12 bg-emerald-50 text-[#25D366] rounded-xl flex items-center justify-center shrink-0 shadow-sm border border-emerald-100">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-slate-800 mb-1">WhatsApp Admin</h4>
                        <a href="https://wa.me/6281234567890" target="_blank" class="text-sm text-[#25D366] font-bold hover:underline">+62 812-3456-7890</a>
                    </div>
                </div>

                <!-- Hours -->
                <div class="flex gap-4">
                    <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-xl flex items-center justify-center shrink-0 shadow-sm border border-amber-100">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-slate-800 mb-1 flex items-center gap-2">
                            Operasional
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        </h4>
                        <p class="text-xs text-slate-500 font-light leading-relaxed">
                            Senin - Sabtu: 08:00 - 17:00 WIB<br>
                            Minggu: 09:00 - 15:00 WIB
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Payment Methods Info -->
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                <h4 class="text-[10px] font-bold text-slate-600 uppercase tracking-widest mb-3">Metode Pembayaran</h4>
                <div class="flex flex-wrap gap-2">
                    @php $payments = ['Transfer Bank', 'QRIS', 'GoPay', 'OVO', 'ShopeePay', 'Dana', 'COD']; @endphp
                    @foreach($payments as $p)
                        <span class="bg-white px-3 py-1.5 rounded-lg text-[10px] font-semibold text-slate-500 border border-slate-200 shadow-sm">{{ $p }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Right Column (Col span 5) -->
        <div class="lg:col-span-5 space-y-6">
            <!-- WhatsApp CTA Card -->
            <div class="bg-[#25D366] p-8 md:p-10 rounded-3xl text-white reveal-up relative overflow-hidden shadow-xl shadow-[#25D366]/20">
                <div class="absolute top-0 right-0 w-48 h-48 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <h3 class="text-xl md:text-2xl font-black tracking-tight uppercase mb-3 font-display relative z-10">Pesan Grosir Sekarang</h3>
                <p class="text-sm text-white/90 font-light leading-relaxed mb-6 relative z-10">
                    Pemesanan sangat praktis! Klik tombol di bawah untuk terhubung langsung dengan admin kami dan lakukan pemesanan secara instan.
                </p>
                <a href="https://wa.me/6281234567890?text=Halo%20SDM%20%26%20NGR,%20saya%20ingin%20memesan%20kaos%20kaki" 
                   target="_blank"
                   class="relative z-10 inline-flex items-center gap-2 bg-white text-[#25D366] px-8 py-3.5 rounded-xl font-bold text-[11px] uppercase tracking-wider hover:bg-slate-900 hover:text-white transition-all shadow-md">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.03L.789 23.654l4.768-1.449A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75c-2.156 0-4.154-.675-5.803-1.823l-.416-.27-2.828.86.876-2.737-.296-.44A9.72 9.72 0 012.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75z"/></svg>
                    Chat Sekarang
                </a>
            </div>
            
            <!-- Social Media -->
            <div class="bg-slate-50 p-6 md:p-8 rounded-3xl shadow-sm border border-slate-100 reveal-up">
                <h3 class="text-base font-bold text-slate-800 tracking-tight uppercase mb-2 font-display">Ikuti Media Sosial</h3>
                <p class="text-[11px] text-slate-500 font-light mb-5">Dapatkan update produk terbaru dan info penawaran menarik dari kami.</p>
                <div class="flex gap-3">
                    <a href="#" class="w-10 h-10 bg-gradient-to-br from-purple-500 via-pink-500 to-orange-400 rounded-xl flex items-center justify-center text-white hover:-translate-y-1 transition-transform shadow-md">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-900 rounded-xl flex items-center justify-center text-white hover:-translate-y-1 transition-transform shadow-md">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2a6.34 6.34 0 0010.86 4.48 6.34 6.34 0 001.82-4.48V8.39a8.26 8.26 0 004.77 1.52V6.49a4.84 4.84 0 01-1.01.2z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white hover:-translate-y-1 transition-transform shadow-md">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
