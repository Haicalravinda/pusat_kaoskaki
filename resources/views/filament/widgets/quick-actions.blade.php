<x-filament-widgets::widget>
    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:1rem;">
        <!-- Tambah Produk -->
        <a href="{{ \App\Filament\Resources\ProductResource::getUrl('create') }}" class="group" style="position:relative; background:white; padding:1.25rem 1.5rem; border-radius:1rem; border:1px solid #f1f5f9; box-shadow:0 1px 3px rgba(0,0,0,0.04); overflow:hidden; text-decoration:none; transition:all 0.3s ease;">
            <div style="position:absolute; top:0; right:0; padding:0.75rem; opacity:0.04;">
                <x-heroicon-o-cube class="w-14 h-14 text-blue-900" />
            </div>
            <div style="position:relative; z-index:10;">
                <div style="width:2.5rem; height:2.5rem; background:#eff6ff; border-radius:0.75rem; display:flex; align-items:center; justify-content:center; margin-bottom:0.75rem;">
                    <x-heroicon-o-plus class="w-4 h-4 text-blue-600" />
                </div>
                <h3 style="font-size:0.85rem; font-weight:700; color:#1e293b; margin:0 0 0.2rem 0;">Tambah Produk</h3>
                <p style="font-size:0.7rem; color:#94a3b8; margin:0; line-height:1.4;">Tambahkan kaos kaki baru ke katalog.</p>
            </div>
        </a>

        <!-- Monitor Pesanan -->
        <a href="{{ \App\Filament\Resources\OrderResource::getUrl('index') }}" class="group" style="position:relative; background:white; padding:1.25rem 1.5rem; border-radius:1rem; border:1px solid #f1f5f9; box-shadow:0 1px 3px rgba(0,0,0,0.04); overflow:hidden; text-decoration:none; transition:all 0.3s ease;">
            <div style="position:absolute; top:0; right:0; padding:0.75rem; opacity:0.04;">
                <x-heroicon-o-shopping-bag class="w-14 h-14 text-amber-900" />
            </div>
            <div style="position:relative; z-index:10;">
                <div style="width:2.5rem; height:2.5rem; background:#fffbeb; border-radius:0.75rem; display:flex; align-items:center; justify-content:center; margin-bottom:0.75rem;">
                    <x-heroicon-o-shopping-bag class="w-4 h-4 text-amber-600" />
                </div>
                <h3 style="font-size:0.85rem; font-weight:700; color:#1e293b; margin:0 0 0.2rem 0;">Monitor Pesanan</h3>
                <p style="font-size:0.7rem; color:#94a3b8; margin:0; line-height:1.4;">Pantau pesanan pelanggan realtime.</p>
            </div>
        </a>

        <!-- Kategori -->
        <a href="{{ \App\Filament\Resources\CategoryResource::getUrl('index') }}" class="group" style="position:relative; background:white; padding:1.25rem 1.5rem; border-radius:1rem; border:1px solid #f1f5f9; box-shadow:0 1px 3px rgba(0,0,0,0.04); overflow:hidden; text-decoration:none; transition:all 0.3s ease;">
            <div style="position:absolute; top:0; right:0; padding:0.75rem; opacity:0.04;">
                <x-heroicon-o-tag class="w-14 h-14 text-purple-900" />
            </div>
            <div style="position:relative; z-index:10;">
                <div style="width:2.5rem; height:2.5rem; background:#faf5ff; border-radius:0.75rem; display:flex; align-items:center; justify-content:center; margin-bottom:0.75rem;">
                    <x-heroicon-o-tag class="w-4 h-4 text-purple-600" />
                </div>
                <h3 style="font-size:0.85rem; font-weight:700; color:#1e293b; margin:0 0 0.2rem 0;">Kategori</h3>
                <p style="font-size:0.7rem; color:#94a3b8; margin:0; line-height:1.4;">Kelola kategori produk kaos kaki.</p>
            </div>
        </a>
    </div>

    <style>
        .group[style*="background:white"]:hover {
            box-shadow: 0 8px 25px -5px rgba(15,23,42,0.08) !important;
            transform: translateY(-2px);
        }
    </style>
</x-filament-widgets::widget>
