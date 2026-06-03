<x-filament-widgets::widget>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Tambah Produk -->
        <a href="{{ \App\Filament\Resources\ProductResource::getUrl('create') }}" class="group relative bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-slate-100 overflow-hidden">
            <div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition-opacity">
                <x-heroicon-o-cube class="w-16 h-16 text-blue-900" />
            </div>
            <div class="relative z-10">
                <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <x-heroicon-o-plus class="w-5 h-5 text-blue-600" />
                </div>
                <h3 class="text-sm font-bold text-slate-800 mb-1">Tambah Produk</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Tambahkan kaos kaki baru ke katalog.</p>
            </div>
        </a>

        <!-- Monitor Pesanan -->
        <a href="{{ \App\Filament\Resources\OrderResource::getUrl('index') }}" class="group relative bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-slate-100 overflow-hidden">
            <div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition-opacity">
                <x-heroicon-o-shopping-bag class="w-16 h-16 text-amber-900" />
            </div>
            <div class="relative z-10">
                <div class="w-11 h-11 bg-amber-50 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <x-heroicon-o-shopping-bag class="w-5 h-5 text-amber-600" />
                </div>
                <h3 class="text-sm font-bold text-slate-800 mb-1">Monitor Pesanan</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Pantau pesanan pelanggan realtime.</p>
            </div>
        </a>

        <!-- Stok Gudang -->
        <a href="{{ \App\Filament\Resources\InventoryResource::getUrl('index') }}" class="group relative bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-slate-100 overflow-hidden">
            <div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition-opacity">
                <x-heroicon-o-archive-box class="w-16 h-16 text-emerald-900" />
            </div>
            <div class="relative z-10">
                <div class="w-11 h-11 bg-emerald-50 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <x-heroicon-o-archive-box class="w-5 h-5 text-emerald-600" />
                </div>
                <h3 class="text-sm font-bold text-slate-800 mb-1">Stok Gudang</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Kontrol stok bahan baku gudang.</p>
            </div>
        </a>

        <!-- Kategori -->
        <a href="{{ \App\Filament\Resources\CategoryResource::getUrl('index') }}" class="group relative bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-slate-100 overflow-hidden">
            <div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition-opacity">
                <x-heroicon-o-tag class="w-16 h-16 text-purple-900" />
            </div>
            <div class="relative z-10">
                <div class="w-11 h-11 bg-purple-50 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <x-heroicon-o-tag class="w-5 h-5 text-purple-600" />
                </div>
                <h3 class="text-sm font-bold text-slate-800 mb-1">Kategori</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Kelola kategori produk kaos kaki.</p>
            </div>
        </a>
    </div>
</x-filament-widgets::widget>
