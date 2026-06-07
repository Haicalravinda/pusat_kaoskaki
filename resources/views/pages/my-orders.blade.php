@extends('layouts.app')

@section('title', 'Pesanan Saya | SDM Pusat Kaos Kaki')

@section('content')
@include('partials.navbar')

<div class="flex-grow bg-slate-50/50 py-12 px-4 md:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight font-display">Pesanan Saya</h1>
                <p class="text-slate-500 text-sm mt-1">Pantau dan kelola riwayat pemesanan produk Anda di sini.</p>
            </div>
            
            <a href="{{ route('products') }}" 
               class="inline-flex items-center gap-2 bg-blue-brand text-white px-5 py-3 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-blue-700 transition-all hover:shadow-lg hover:shadow-blue-brand/20 self-start md:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Pesan Baru
            </a>
        </div>

        @if($orders->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-12 text-center max-w-md mx-auto mt-8">
                <div class="w-16 h-16 bg-blue-50 text-blue-brand rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                </div>
                <h3 class="font-bold text-slate-800 text-lg font-display">Belum ada pesanan</h3>
                <p class="text-slate-400 text-xs mt-2 leading-relaxed">Anda belum memiliki riwayat pemesanan. Mulai jelajahi produk kaos kaki premium kami sekarang.</p>
                <a href="{{ route('products') }}" class="mt-6 inline-block bg-slate-900 text-white px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-slate-800 transition-colors">Lihat Produk</a>
            </div>
        @else
            <div class="flex flex-col gap-5">
                @foreach($orders as $order)
                    @php
                        $firstItem = $order->items->first();
                        $product = $firstItem->product ?? null;
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden">
                        {{-- Top Header info --}}
                        <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-100 flex flex-wrap justify-between items-center gap-3">
                            <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                <span>No. Order: <strong class="text-slate-800 uppercase">SDM-{{ $order->id }}</strong></span>
                                <span class="text-slate-300">|</span>
                                <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            
                            <div class="flex gap-2">
                                {{-- Status Label --}}
                                @php
                                    $statusColors = match($order->status) {
                                        'pending'    => 'bg-amber-50 text-amber-700 border-amber-200/60',
                                        'processing' => 'bg-blue-50 text-blue-700 border-blue-200/60',
                                        'shipped'    => 'bg-purple-50 text-purple-700 border-purple-200/60',
                                        'completed'  => 'bg-emerald-50 text-emerald-700 border-emerald-200/60',
                                        'cancelled'  => 'bg-rose-50 text-rose-700 border-rose-200/60',
                                        default      => 'bg-slate-50 text-slate-700 border-slate-200/60',
                                    };
                                    
                                    $payColors = match($order->payment_status) {
                                        'paid'    => 'bg-emerald-50 text-emerald-700 border-emerald-200/60',
                                        'unpaid'  => 'bg-amber-50 text-amber-700 border-amber-200/60',
                                        'failed', 'expired' => 'bg-rose-50 text-rose-700 border-rose-200/60',
                                        default   => 'bg-slate-50 text-slate-700 border-slate-200/60',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border {{ $statusColors }}">
                                    Status: {{ $order->status_label }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border {{ $payColors }}">
                                    Pembayaran: {{ $order->payment_status_label }}
                                </span>
                            </div>
                        </div>

                        {{-- Order body --}}
                        <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div class="flex items-center gap-4">
                                {{-- Product Thumbnail --}}
                                <div class="w-16 h-16 rounded-xl bg-slate-100 overflow-hidden border border-slate-100 flex-shrink-0">
                                    @if($product && $product->image)
                                        <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="64" height="64" loading="lazy" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                </div>

                                {{-- Product Details --}}
                                <div>
                                    <h4 class="font-bold text-slate-800 text-sm md:text-base leading-tight">{{ $product->name ?? 'Produk dihapus' }}</h4>
                                    <p class="text-xs text-slate-400 mt-1">Jumlah: {{ $firstItem->quantity }} pasang &bull; @ Rp {{ number_format($firstItem->price, 0, ',', '.') }}</p>
                                    @if($order->items->count() > 1)
                                        <span class="inline-block mt-1 text-[10px] font-bold text-blue-brand">+{{ $order->items->count() - 1 }} produk lainnya</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Price & Action Button --}}
                            <div class="flex flex-col md:items-end justify-between gap-4 md:text-right border-t md:border-t-0 pt-4 md:pt-0 border-slate-100">
                                <div>
                                    <span class="text-xs text-slate-400">Total Belanja</span>
                                    <p class="font-black text-slate-800 text-base md:text-lg mt-0.5">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                </div>
                                
                                <div class="flex gap-2">
                                    <a href="{{ route('user.orders.show', $order->id) }}" 
                                       class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 border border-slate-200 hover:bg-slate-50 transition-colors">
                                        Detail Pesanan
                                    </a>
                                    
                                    @if($order->payment_status === 'unpaid' && $order->snap_token)
                                        <button onclick="payOrder('{{ $order->snap_token }}', '{{ $order->id }}')" 
                                                class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-brand hover:bg-blue-700 hover:shadow-md transition-all">
                                            Bayar Sekarang
                                        </button>
                                    @endif

                                    @if($order->status === 'completed' && $order->payment_status === 'paid')
                                        <a href="{{ route('user.orders.receipt', $order->id) }}" 
                                           target="_blank"
                                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors shadow-sm shadow-emerald-600/10">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                                            Unduh Struk
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@include('partials.footer')

@push('scripts')
<script>
    function payOrder(snapToken, orderId) {
        if (snapToken.startsWith('MOCK-SNAP-TOKEN-')) {
            // Simulated Mock Payment flow
            if (confirm("Simulasi pembayaran untuk demo: Konfirmasi bayar sekarang?")) {
                fetch(`/api/checkout/${orderId}/complete`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    window.location.reload();
                });
            }
            return;
        }

        // Midtrans Snap flow
        window.snap.pay(snapToken, {
            onSuccess: function(result){
                fetch(`/api/checkout/${orderId}/complete`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(() => {
                    window.location.reload();
                });
            },
            onPending: function(result){
                alert("Menunggu pembayaran Anda!");
            },
            onError: function(result){
                alert("Pembayaran gagal!");
            }
        });
    }
</script>
@endpush
@endsection
