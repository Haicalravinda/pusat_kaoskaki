@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->id . ' | SDM Pusat Kaos Kaki')

@section('content')
@include('partials.navbar')

<div class="flex-grow bg-slate-50/50 py-12 px-4 md:px-8">
    <div class="max-w-4xl mx-auto">
        {{-- Breadcrumbs & Back Button --}}
        <div class="mb-6">
            <a href="{{ route('user.orders') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-blue-brand transition-colors uppercase tracking-wider">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                Kembali ke Pesanan Saya
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left column: Details & Status Track --}}
            <div class="lg:col-span-2 flex flex-col gap-6">
                {{-- Order Card & Track --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-4 mb-6">
                        <div>
                            <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Kode Pesanan</span>
                            <h2 class="text-lg font-black text-slate-800 font-display uppercase mt-0.5">SDM-{{ $order->id }}</h2>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Tanggal Pemesanan</span>
                            <p class="text-sm font-bold text-slate-700 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    {{-- Dynamic visual tracking workflow steps --}}
                    <div class="mb-8">
                        <h3 class="text-sm font-bold text-slate-800 font-display mb-4">Status Perjalanan Pesanan</h3>
                        
                        @php
                            $steps = [
                                'pending'    => ['title' => 'Dipesan', 'desc' => 'Pesanan berhasil dibuat, menunggu konfirmasi.'],
                                'processing' => ['title' => 'Diproses', 'desc' => 'Pesanan sedang disiapkan di gudang kami.'],
                                'shipped'    => ['title' => 'Dikirim', 'desc' => 'Pesanan telah diserahkan ke kurir pengiriman.'],
                                'completed'  => ['title' => 'Selesai', 'desc' => 'Pesanan telah diterima oleh pembeli.'],
                            ];
                            
                            $currentStatus = $order->status;
                            if($currentStatus === 'cancelled') {
                                $steps['cancelled'] = ['title' => 'Dibatalkan', 'desc' => 'Pesanan ini telah dibatalkan.'];
                            }
                            
                            // Map step indices for rendering order state flow
                            $keys = array_keys($steps);
                            $currentIndex = array_search($currentStatus, $keys);
                            if ($currentIndex === false) $currentIndex = 0;
                        @endphp

                        <div class="relative flex flex-col gap-6 pl-6 border-l-2 border-slate-100">
                            @foreach($steps as $key => $step)
                                @php
                                    $index = array_search($key, $keys);
                                    $isActive = $index <= $currentIndex;
                                    $isCurrent = $key === $currentStatus;
                                @endphp
                                <div class="relative">
                                    {{-- Dot indicator indicator icon bubble --}}
                                    <div class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full border-2 flex items-center justify-center transition-colors duration-300
                                        {{ $isCurrent ? 'bg-blue-brand border-blue-brand scale-110 shadow-lg shadow-blue-brand/35 ring-4 ring-blue-50' : ($isActive ? 'bg-blue-brand border-blue-brand' : 'bg-white border-slate-200') }}">
                                        @if($isActive && !$isCurrent)
                                            <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </div>
                                    
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold transition-colors duration-200 {{ $isCurrent ? 'text-blue-brand' : ($isActive ? 'text-slate-800' : 'text-slate-400') }}">
                                            {{ $step['title'] }}
                                        </span>
                                        <span class="text-[11px] mt-0.5 leading-relaxed {{ $isActive ? 'text-slate-500' : 'text-slate-400' }}">
                                            {{ $step['desc'] }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Product details list card --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-slate-800 font-display border-b border-slate-100 pb-3 mb-4">Rincian Produk</h3>
                    
                    <div class="divide-y divide-slate-100">
                        @foreach($order->items as $item)
                            @php $product = $item->product; @endphp
                            <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 bg-slate-100 rounded-lg overflow-hidden border border-slate-100 flex-shrink-0">
                                        @if($product && $product->image)
                                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="48" height="48" loading="lazy" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-xs text-slate-800 leading-tight">{{ $product->name ?? 'Produk Dihapus' }}</h4>
                                        <p class="text-[10px] text-slate-400 mt-1">
                                            @ Rp {{ number_format($item->price, 0, ',', '.') }} &times; {{ $item->quantity }} pasang
                                            @if($item->size)
                                                &bull; Size: <span class="font-semibold text-slate-600">{{ $item->size }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <span class="font-bold text-xs text-slate-800">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right column: Billing summary / Shipping details --}}
            <div class="flex flex-col gap-6">
                {{-- Payment / Summary Card --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-slate-800 font-display border-b border-slate-100 pb-3 mb-4">Informasi Pembayaran</h3>
                    
                    <div class="flex flex-col gap-3 text-xs mb-5">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400">Metode</span>
                            <span class="font-semibold text-slate-700">{{ $order->payment_method ?? 'Midtrans' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400">Status Bayar</span>
                            @php
                                $payColors = match($order->payment_status) {
                                    'paid'    => 'bg-emerald-50 text-emerald-700 border-emerald-200/60',
                                    'unpaid'  => 'bg-amber-50 text-amber-700 border-amber-200/60',
                                    default   => 'bg-rose-50 text-rose-700 border-rose-200/60',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded-md font-bold uppercase text-[9px] border {{ $payColors }}">{{ $order->payment_status_label }}</span>
                        </div>
                        <div class="flex justify-between items-center border-t border-slate-100 pt-3 mt-1">
                            <span class="font-bold text-slate-800">Total Biaya</span>
                            <span class="font-black text-slate-900 text-sm">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if($order->payment_status === 'unpaid' && $order->snap_token)
                        <button onclick="payOrder('{{ $order->snap_token }}', '{{ $order->id }}')" 
                                class="w-full text-center bg-blue-brand text-white py-3 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-brand/20 transition-all">
                            Bayar Sekarang
                        </button>
                    @endif

                    @if($order->status === 'completed' && $order->payment_status === 'paid')
                        <a href="{{ route('user.orders.receipt', $order->id) }}" 
                           target="_blank"
                           class="w-full text-center inline-flex items-center justify-center gap-1.5 bg-emerald-600 text-white py-3 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-emerald-700 hover:shadow-lg transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                            Unduh Struk PDF
                        </a>
                    @endif
                </div>

                {{-- Delivery Destination Card --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 text-left">
                    <h3 class="text-sm font-bold text-slate-800 font-display border-b border-slate-100 pb-3 mb-4">Informasi Pengiriman</h3>
                    
                    @php
                        // Extract address and notes custom formatted in CheckoutController
                        $addressParts = explode(' | Catatan: ', $order->notes);
                        $address = $addressParts[0] ?? $order->notes;
                        $notes = $addressParts[1] ?? '-';
                    @endphp

                    <div class="flex flex-col gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 font-semibold block uppercase text-[10px] tracking-wider mb-1">Nama Penerima</span>
                            <span class="font-bold text-slate-800 text-sm">{{ $order->customer_name }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-semibold block uppercase text-[10px] tracking-wider mb-1">Alamat Lengkap</span>
                            <p class="text-slate-600 leading-relaxed font-semibold">{{ $address }}</p>
                        </div>
                        @if($notes && $notes !== '-')
                            <div>
                                <span class="text-slate-400 font-semibold block uppercase text-[10px] tracking-wider mb-1">Catatan Tambahan</span>
                                <p class="text-amber-700 bg-amber-50/50 p-2.5 rounded-lg border border-amber-100/70 leading-relaxed">{{ $notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')

@push('scripts')
<script>
    function payOrder(snapToken, orderId) {
        if (snapToken.startsWith('MOCK-SNAP-TOKEN-')) {
            if (confirm("Simulasi demo pembayaran: Selesaikan pembayaran sekarang?")) {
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
