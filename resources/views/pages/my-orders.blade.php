@extends('layouts.app')

@section('title', 'Pesanan Saya | SDM Pusat Kaos Kaki')

@section('content')
@include('partials.navbar')

<div class="flex-grow bg-slate-50/40 py-12 px-4 md:px-8 relative overflow-hidden">
    <!-- Decorative background details -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-to-b from-blue-50/30 to-transparent rounded-full blur-[100px] -z-10 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-slate-100/50 rounded-full blur-[80px] -z-10 pointer-events-none"></div>

    <div class="max-w-5xl mx-auto relative z-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10 reveal-up">
            <div class="space-y-1">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight font-display">
                    Pesanan <span class="text-blue-brand">Saya</span>
                </h1>
                <p class="text-slate-500 text-xs font-medium">Pantau dan kelola riwayat pemesanan produk Anda di sini.</p>
            </div>
            
            <a href="{{ route('products') }}" 
               class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-5 py-3.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all hover:shadow-lg hover:shadow-slate-900/10 active:scale-98 self-start md:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Pesan Baru
            </a>
        </div>

        @if(!empty($cart))
            <!-- Keranjang Saya Section -->
            <div x-data="cartApp()" class="mb-14 reveal-up">
                <div x-show="state === 'cart_list'">
                    <div class="flex items-center gap-2 mb-6">
                        <svg class="w-5 h-5 text-blue-brand" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" /></svg>
                        <h2 class="text-lg font-black text-slate-800 tracking-tight font-display uppercase">Keranjang Saya</h2>
                    </div>
                    
                    <div class="grid lg:grid-cols-12 gap-8 items-start">
                        <!-- Cart Items (Col Span 7) -->
                        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/50 shadow-[0_4px_25px_rgba(15,23,42,0.02)] p-6 space-y-6">
                            <template x-for="(item, cartId) in cartItems" :key="cartId">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-6 border-b border-slate-100 last:border-0 last:pb-0 transition-all">
                                    <div class="flex items-center gap-4">
                                        <!-- Product Image -->
                                        <div class="w-20 h-20 rounded-2xl bg-slate-50 overflow-hidden border border-slate-100 flex-shrink-0 relative">
                                            <template x-if="item.image">
                                                <img :src="item.image.startsWith('http') ? item.image : '/storage/' + item.image" :alt="item.name" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!item.image">
                                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                </div>
                                            </template>
                                        </div>

                                        <!-- Details -->
                                        <div class="space-y-1">
                                            <h4 class="font-extrabold text-slate-800 text-sm leading-snug" x-text="item.name"></h4>
                                            <p class="text-xs font-bold text-blue-brand" x-text="'Rp ' + Number(item.price).toLocaleString('id-ID')"></p>
                                            <div class="flex flex-wrap gap-1">
                                                <template x-if="item.size">
                                                    <p class="text-[10px] text-slate-500 bg-slate-100/80 px-2 py-0.5 rounded font-bold" x-text="'Size: ' + item.size"></p>
                                                </template>
                                                <template x-if="item.notes">
                                                    <p class="text-[10px] text-slate-400 bg-slate-50 px-2 py-0.5 rounded" x-text="'Catatan: ' + item.notes"></p>
                                                </template>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Actions & Qty -->
                                    <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-start border-t sm:border-t-0 pt-4 sm:pt-0 border-slate-50">
                                        <!-- Quantity controls -->
                                        <div class="flex items-center border border-slate-200/80 rounded-xl overflow-hidden bg-slate-50 shadow-sm">
                                            <button type="button" @click="updateQty(cartId, item.quantity - 1)" class="w-8 h-8 flex items-center justify-center hover:bg-slate-100 transition-colors text-slate-500 font-extrabold cursor-pointer">-</button>
                                            <span class="px-3 text-xs font-black text-slate-800" x-text="item.quantity"></span>
                                            <button type="button" @click="updateQty(cartId, item.quantity + 1)" class="w-8 h-8 flex items-center justify-center hover:bg-slate-100 transition-colors text-slate-500 font-extrabold cursor-pointer">+</button>
                                        </div>

                                        <!-- Remove button -->
                                        <button type="button" @click="removeItem(cartId)" class="text-rose-500 hover:text-rose-700 p-2 hover:bg-rose-50/50 rounded-xl transition-colors cursor-pointer" title="Hapus Produk">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Delivery details & checkout (Col Span 5) -->
                        <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/50 shadow-[0_4px_25px_rgba(15,23,42,0.02)] p-6 md:p-8 space-y-6">
                            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                                <h3 class="text-xs font-black uppercase font-display tracking-widest text-slate-800">Detail Pengiriman</h3>
                            </div>
                            
                            <form @submit.prevent="submitCheckout()" class="space-y-4">
                                <div class="space-y-1.5">
                                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest">Nama Penerima</label>
                                    <input type="text" x-model="customerName" required class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-4 py-3.5 text-xs font-semibold text-slate-800 outline-none focus:border-blue-brand focus:bg-white focus:ring-4 focus:ring-blue-brand/5 transition-all">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest">No. WhatsApp</label>
                                    <input type="text" x-model="customerPhone" required class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-4 py-3.5 text-xs font-semibold text-slate-800 outline-none focus:border-blue-brand focus:bg-white focus:ring-4 focus:ring-blue-brand/5 transition-all">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest">Alamat Lengkap</label>
                                    <textarea x-model="customerAddress" rows="2" required class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-4 py-3.5 text-xs font-semibold text-slate-800 outline-none focus:border-blue-brand focus:bg-white focus:ring-4 focus:ring-blue-brand/5 transition-all resize-none"></textarea>
                                </div>

                                <div class="space-y-1.5">
                                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest">Catatan Tambahan (Opsional)</label>
                                    <input type="text" x-model="notes" class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-4 py-3.5 text-xs font-semibold text-slate-800 outline-none focus:border-blue-brand focus:bg-white focus:ring-4 focus:ring-blue-brand/5 transition-all" placeholder="Contoh: Titip di pos satpam">
                                </div>

                                <div class="border-t border-slate-100 pt-4 flex justify-between items-end">
                                    <span class="text-[9px] font-black uppercase tracking-widest text-slate-400">Total Pembayaran</span>
                                    <span class="text-xl font-black text-blue-brand font-display" x-text="'Rp ' + Number(totalCartPrice).toLocaleString('id-ID')"></span>
                                </div>

                                <button type="submit" :disabled="loading" class="w-full mt-4 py-4 bg-gradient-to-r from-blue-brand to-blue-700 hover:from-blue-700 hover:to-blue-800 disabled:opacity-50 text-white rounded-xl text-xs font-black uppercase tracking-wider shadow-md hover:shadow-lg hover:shadow-blue-brand/10 transition-all flex items-center justify-center gap-2 active:scale-98 cursor-pointer">
                                    <svg class="w-4 h-4 animate-spin" x-show="loading" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    <span x-text="loading ? 'Memproses...' : 'Checkout & Bayar Sekarang'"></span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Simulation Midtrans Gateway Panel State (Shown when state is 'mock_payment') -->
                <div x-show="state === 'mock_payment'" x-cloak class="bg-slate-950 border border-slate-800 rounded-[2rem] p-6 md:p-10 shadow-2xl space-y-6 max-w-lg mx-auto text-white">
                    <div class="text-center space-y-2">
                        <span class="inline-block text-[9px] font-black uppercase tracking-[0.25em] bg-blue-500/20 text-[#00C9FF] px-4 py-2 rounded-full border border-blue-500/25">Midtrans Sandbox Simulator</span>
                        <h4 class="text-lg font-black tracking-wide uppercase font-display">Virtual Account Transfer</h4>
                        <p class="text-[11px] text-slate-400 font-medium leading-relaxed">Pengujian transaksi instan gerbang pembayaran Midtrans tanpa dana riil.</p>
                    </div>

                    <!-- Sleek Virtual Card design -->
                    <div class="bg-white/5 border border-white/10 rounded-2.5xl p-6 space-y-4 relative overflow-hidden">
                        <div class="absolute -bottom-10 -right-10 w-28 h-28 bg-[#00C9FF]/10 rounded-full blur-2xl"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-[9px] text-slate-400 uppercase tracking-wider font-semibold">Merchant</span>
                            <span class="text-xs font-bold text-white uppercase tracking-wider">SDM Pusat Kaos Kaki</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[9px] text-slate-400 uppercase tracking-wider font-semibold">Tagihan ID</span>
                            <span class="text-xs font-mono text-blue-300 font-bold" x-text="'ORD-' + orderId"></span>
                        </div>
                        <div class="border-t border-white/5 pt-4 flex justify-between items-center">
                            <span class="text-[9px] text-slate-400 uppercase tracking-wider font-semibold">Total Pembayaran</span>
                            <span class="text-lg font-black text-[#00C9FF]" x-text="'Rp ' + Number(totalPrice).toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <div class="space-y-4 text-slate-800">
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Pilih Bank Simulasi</label>
                            <div class="relative">
                                <select class="w-full bg-white border border-slate-700 rounded-xl px-4 py-3.5 text-xs font-bold outline-none appearance-none transition-colors">
                                    <option value="bca">BCA Virtual Account</option>
                                    <option value="mandiri">Mandiri Bill Payment</option>
                                    <option value="bni">BNI Virtual Account</option>
                                    <option value="gopay">QRIS / Gopay</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Nomor Rekening Virtual</label>
                            <div class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-4 font-mono text-xs md:text-sm font-black text-[#00C9FF] flex justify-between items-center border-dashed">
                                <span class="tracking-widest">88012081234567890</span>
                                <span class="text-[9px] uppercase tracking-widest bg-[#00C9FF]/20 text-[#00C9FF] px-3 py-1.5 rounded font-sans font-black shadow-sm cursor-pointer hover:bg-[#00C9FF]/30 transition-colors">Copy</span>
                            </div>
                        </div>
                    </div>

                    <button @click="confirmPayment()" :disabled="loading" class="w-full py-4 bg-[#00C9FF] hover:bg-[#00b0e0] text-slate-950 rounded-2xl text-xs md:text-sm font-black uppercase tracking-wider flex items-center justify-center gap-2.5 transition-all shadow-lg shadow-[#00C9FF]/20 active:scale-98 cursor-pointer">
                        <svg class="w-5 h-5 animate-spin" x-show="loading" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="loading ? 'Memproses VA Transfer...' : 'Selesaikan Pembayaran'"></span>
                    </button>
                </div>

                <!-- Transaction Success Showcase State -->
                <div x-show="state === 'success'" x-cloak class="bg-white border border-slate-200/60 rounded-[2.5rem] p-8 md:p-12 shadow-[0_8px_30px_rgba(0,0,0,0.02)] text-center space-y-6 max-w-lg mx-auto">
                    <div class="w-16 h-16 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mx-auto border border-emerald-100 shadow-sm shadow-emerald-100/50">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="space-y-2">
                        <span class="text-[9px] font-black uppercase tracking-[0.25em] bg-emerald-50 text-emerald-700 px-3.5 py-1.5 rounded-full border border-emerald-200/50 inline-block">Pembayaran Sukses</span>
                        <h4 class="text-xl font-black font-display uppercase tracking-tight text-slate-800 pt-2">Terima Kasih Atas Pembelian Anda!</h4>
                        <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed font-normal">Pembayaran Anda telah sukses diverifikasi oleh sistem pembayaran otomatis kami.</p>
                    </div>

                    <!-- Receipt Details Box -->
                    <div class="bg-slate-50/50 border border-slate-100 rounded-2xl p-6 text-left space-y-3.5 font-light">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Penerima</span>
                            <span class="font-bold text-slate-800 text-xs" x-text="customerName"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Order ID</span>
                            <span class="font-mono font-bold text-blue-brand text-xs" x-text="'ORD-' + orderId"></span>
                        </div>
                        <div class="border-t border-slate-200/60 pt-3.5 flex justify-between items-center text-xs">
                            <span class="text-slate-500 uppercase tracking-wider font-extrabold text-[9px]">Total Terbayar</span>
                            <span class="text-base font-black text-blue-brand" x-text="'Rp ' + Number(totalPrice).toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="button" @click="window.location.reload()" class="w-full py-3.5 bg-blue-brand hover:bg-blue-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                            Lihat Riwayat Pesanan
                        </button>
                    </div>
                </div>
            </div>
        @endif

        @if($orders->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200/50 shadow-[0_4px_25px_rgba(15,23,42,0.02)] p-12 text-center max-w-md mx-auto mt-8 reveal-up">
                <div class="w-16 h-16 bg-blue-50 text-blue-brand rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                </div>
                <h3 class="font-extrabold text-slate-800 text-lg font-display">Belum ada pesanan</h3>
                <p class="text-slate-400 text-xs mt-2 leading-relaxed">Anda belum memiliki riwayat pemesanan. Mulai jelajahi produk kaos kaki premium kami sekarang.</p>
                <a href="{{ route('products') }}" class="mt-6 inline-block bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl text-xs font-black uppercase tracking-wider transition-colors active:scale-98">Lihat Produk</a>
            </div>
        @else
            <div class="flex flex-col gap-5 reveal-up">
                @foreach($orders as $order)
                    @php
                        $firstItem = $order->items->first();
                        $product = $firstItem->product ?? null;
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200/50 shadow-sm hover:shadow-[0_8px_30px_rgba(0,0,0,0.03)] hover:scale-[1.005] transition-all duration-300 overflow-hidden">
                        {{-- Top Header info --}}
                        <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-100 flex flex-wrap justify-between items-center gap-3">
                            <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                <span>No. Order: <strong class="text-slate-800 uppercase font-mono">SDM-{{ $order->id }}</strong></span>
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
                                <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider border {{ $statusColors }}">
                                    {{ $order->status_label }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider border {{ $payColors }}">
                                    {{ $order->payment_status_label }}
                                </span>
                            </div>
                        </div>

                        {{-- Order body --}}
                        <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div class="flex items-center gap-4">
                                {{-- Product Thumbnail --}}
                                <div class="w-16 h-16 rounded-xl bg-slate-50 overflow-hidden border border-slate-100 flex-shrink-0">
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
                                    <h4 class="font-extrabold text-slate-800 text-sm md:text-base leading-snug">{{ $product->name ?? 'Produk dihapus' }}</h4>
                                    <p class="text-xs text-slate-400 mt-1">
                                        Jumlah: {{ $firstItem->quantity }} pasang 
                                        @if($firstItem->size)
                                            &bull; Size: <span class="font-bold text-slate-700">{{ $firstItem->size }}</span>
                                        @endif
                                        &bull; @ Rp {{ number_format($firstItem->price, 0, ',', '.') }}
                                    </p>
                                    @if($order->items->count() > 1)
                                        <span class="inline-block mt-1.5 text-[9px] font-black text-blue-brand px-2 py-0.5 bg-blue-50 rounded-md">+{{ $order->items->count() - 1 }} produk lainnya</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Price & Action Button --}}
                            <div class="flex flex-col md:items-end justify-between gap-4 md:text-right border-t md:border-t-0 pt-4 md:pt-0 border-slate-100">
                                <div>
                                    <span class="text-xs text-slate-400">Total Belanja</span>
                                    <p class="font-black text-slate-800 text-base md:text-lg mt-0.5 font-display">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                </div>
                                
                                <div class="flex gap-2">
                                    <a href="{{ route('user.orders.show', $order->id) }}" 
                                       class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 border border-slate-200 hover:bg-slate-50 transition-colors active:scale-95">
                                        Detail Pesanan
                                    </a>
                                    
                                    @if($order->payment_status === 'unpaid' && $order->snap_token)
                                        <button onclick="payOrder('{{ $order->snap_token }}', '{{ $order->id }}')" 
                                                class="px-4 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider text-white bg-blue-brand hover:bg-blue-700 hover:shadow-md transition-all active:scale-95">
                                            Bayar Sekarang
                                        </button>
                                    @endif

                                    @if($order->status === 'completed' && $order->payment_status === 'paid')
                                        <a href="{{ route('user.orders.receipt', $order->id) }}" 
                                           target="_blank"
                                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider text-white bg-emerald-600 hover:bg-emerald-700 transition-colors shadow-sm shadow-emerald-600/10 active:scale-95">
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
    function cartApp() {
        return {
            cartItems: @json($cart ?? []),
            loading: false,
            customerName: @js(Auth::user()->name),
            customerPhone: @js(Auth::user()->phone ?? ''),
            customerAddress: @js(Auth::user()->orders()->latest()->first()?->customer_address ?? ''),
            notes: '',
            
            // For checkout flow
            state: 'cart_list', // 'cart_list', 'mock_payment', 'success'
            orderId: null,
            totalPrice: 0,
            
            get totalCartPrice() {
                let total = 0;
                Object.keys(this.cartItems).forEach(key => {
                    let item = this.cartItems[key];
                    total += item.price * item.quantity;
                });
                return total;
            },

            updateQty(cartId, qty) {
                if (qty < 1) return;
                
                this.cartItems[cartId].quantity = qty;
                
                fetch('{{ route('cart.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        cart_id: cartId,
                        quantity: qty
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        alert(data.message);
                        window.location.reload();
                    }
                })
                .catch(err => {
                    alert('Gagal memperbarui keranjang.');
                });
            },

            removeItem(cartId) {
                if (!confirm('Apakah Anda yakin ingin menghapus produk ini dari keranjang?')) return;
                
                delete this.cartItems[cartId];
                
                fetch(`/cart/remove/${cartId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (Object.keys(this.cartItems).length === 0) {
                            window.location.reload();
                        }
                    } else {
                        alert(data.message);
                    }
                });
            },

            submitCheckout() {
                this.loading = true;
                
                fetch('{{ route('cart.checkout') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        customer_name: this.customerName,
                        customer_phone: this.customerPhone,
                        customer_address: this.customerAddress,
                        notes: this.notes
                    })
                })
                .then(res => res.json())
                .then(data => {
                    this.loading = false;
                    
                    if (data.success) {
                        this.orderId = data.order_id;
                        this.totalPrice = data.total_price;
                        
                        if (data.is_mock) {
                            this.state = 'mock_payment';
                        } else {
                            if (typeof snap !== 'undefined') {
                                snap.pay(data.snap_token, {
                                    onSuccess: (result) => {
                                        this.confirmRealPayment();
                                    },
                                    onPending: (result) => {
                                        alert('Transaksi tertunda! Harap segera bayar Virtual Account Anda.');
                                        window.location.reload();
                                    },
                                    onError: (result) => {
                                        alert('Transaksi gagal! Silakan periksa kembali saldo atau kartu Anda.');
                                        window.location.reload();
                                    }
                                });
                            } else {
                                window.location.href = data.redirect_url;
                            }
                        }
                    } else {
                        alert(data.message || 'Gagal melakukan checkout.');
                    }
                })
                .catch(err => {
                    this.loading = false;
                    alert('Terjadi kesalahan jaringan.');
                });
            },

            confirmPayment() {
                this.loading = true;

                fetch(`/api/checkout/${this.orderId}/complete`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    this.loading = false;
                    if (data.success) {
                        this.state = 'success';
                    } else {
                        alert(data.message || 'Gagal menyelesaikan simulasi pembayaran.');
                    }
                })
                .catch(err => {
                    this.loading = false;
                    alert('Kesalahan jaringan saat mengonfirmasi transfer.');
                });
            },

            confirmRealPayment() {
                fetch(`/api/checkout/${this.orderId}/complete`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    this.state = 'success';
                });
            }
        };
    }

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
