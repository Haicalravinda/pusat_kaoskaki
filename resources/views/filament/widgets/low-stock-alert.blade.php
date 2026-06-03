<x-filament-widgets::widget>
    @php
        $lowStockItems = $this->getLowStockItems();
    @endphp

    @if($lowStockItems->count() > 0)
        <div class="bg-white rounded-xl p-6 border-l-4 border-red-500 shadow-sm border border-slate-100">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center">
                    <x-heroicon-o-exclamation-triangle class="w-5 h-5 text-red-500" />
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Peringatan Stok Menipis</h3>
                    <p class="text-xs text-slate-400">{{ $lowStockItems->count() }} item di bawah ambang batas aman</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @foreach($lowStockItems as $item)
                    <div class="flex items-center justify-between p-3 bg-red-50/50 rounded-lg border border-red-100">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $item->name }}</p>
                            <p class="text-[10px] text-red-500 font-bold uppercase tracking-wider">Sisa {{ $item->quantity }} {{ $item->unit }}</p>
                        </div>
                        <a href="{{ \App\Filament\Resources\InventoryResource::getUrl('edit', ['record' => $item]) }}" class="px-3 py-1.5 bg-white text-red-500 text-[10px] font-bold uppercase tracking-wider rounded-lg border border-red-200 hover:bg-red-500 hover:text-white transition-all">Update</a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</x-filament-widgets::widget>
