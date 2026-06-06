<!-- Footer -->
<footer class="py-16 md:py-20 bg-slate-950 text-white px-6 md:px-16 relative overflow-hidden border-t border-white/5">
    <div class="max-w-7xl mx-auto">
        <div class="grid md:grid-cols-4 gap-12 mb-12">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-5">
                    <img src="{{ asset('images/logo_sdm.png') }}" alt="SDM Pusat Kaos Kaki Logo" width="40" height="40" loading="lazy" class="w-10 h-10 rounded-lg object-contain bg-white p-0.5 shadow-md">
                    <div>
                        <span class="text-xl font-extrabold tracking-tight uppercase font-display block leading-tight">SDM Pusat Kaos Kaki</span>
                        <span class="text-[8px] font-bold tracking-[0.2em] uppercase text-slate-400">Pusat Kaos Kaki</span>
                    </div>
                </div>
                <p class="text-sm text-slate-400 font-light leading-relaxed max-w-sm">
                    Distributor utama dan produsen kaos kaki komputerisasi terlengkap. Menyediakan produk sekolah, olahraga, kustom, dan fashion dengan harga grosir langsung dari pabrik.
                </p>
            </div>
            <div>
                <h4 class="text-[9px] font-bold uppercase tracking-[0.25em] text-slate-500 mb-5">Navigasi Utama</h4>
                <div class="space-y-3">
                    <a wire:navigate href="{{ route('about') }}" class="block text-[11px] font-medium text-slate-400 hover:text-white transition-colors">Tentang Kami</a>
                    <a wire:navigate href="{{ route('products') }}" class="block text-[11px] font-medium text-slate-400 hover:text-white transition-colors">Katalog Produk</a>
                    <a wire:navigate href="{{ route('gallery') }}" class="block text-[11px] font-medium text-slate-400 hover:text-white transition-colors">Galeri Toko</a>
                    <a wire:navigate href="{{ route('reseller') }}" class="block text-[11px] font-medium text-slate-400 hover:text-white transition-colors">Program Reseller</a>
                    <a wire:navigate href="{{ route('about') }}#contact" class="block text-[11px] font-medium text-slate-400 hover:text-white transition-colors">Hubungi Kami</a>
                </div>
            </div>
            <div>
                <h4 class="text-[9px] font-bold uppercase tracking-[0.25em] text-slate-500 mb-5">Layanan</h4>
                <div class="space-y-3">
                    <span class="block text-[11px] font-medium text-slate-400">Kaos Kaki Sekolah</span>
                    <span class="block text-[11px] font-medium text-slate-400">Kaos Kaki Olahraga</span>
                    <span class="block text-[11px] font-medium text-slate-400">Kaos Kaki Kantor</span>
                    <span class="block text-[11px] font-medium text-slate-400">Pesanan Kustom</span>
                    <span class="block text-[11px] font-medium text-slate-400">Distribusi Agen</span>
                </div>
            </div>
        </div>
        <div class="border-t border-white/5 pt-6 flex flex-col md:flex-row justify-between items-center gap-4 text-[10px]">
            <span class="text-slate-500">&copy; {{ date('Y') }} SDM Pusat Kaos Kaki. All rights reserved.</span>
            <span class="text-slate-500">Tangerang (Pusat & Gudang Utama) &bull; Indonesia</span>
        </div>
    </div>
</footer>



<!-- Back to Top Button -->
<div x-data="{ show: false }" 
     x-on:scroll.window="show = (window.pageYOffset > 500)"
     x-show="show" x-cloak x-transition.opacity
     class="fixed bottom-6 right-6 z-[140] md:bottom-20">
    <button @click="window.scrollTo({top: 0, behavior: 'smooth'})" 
            class="w-10 h-10 bg-white border border-slate-200 rounded-full shadow-md flex items-center justify-center text-slate-400 hover:bg-slate-50 hover:text-blue-brand transition-all active:scale-90 hidden md:flex">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"></path></svg>
    </button>
</div>
