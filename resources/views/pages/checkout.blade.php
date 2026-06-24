@extends('layouts.app')

@section('title', 'Checkout ' . $product->name . ' | SDM Pusat Kaos Kaki')

@section('content')
@include('partials.navbar')

@php
    $sizes = [];
    if (!empty($product->size)) {
        // Try decoding as JSON array (if saved as raw json array)
        $decoded = json_decode($product->size, true);
        if (is_array($decoded)) {
            $sizes = array_map('trim', $decoded);
        } else {
            // Otherwise parse with traditional separators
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
    }
    // Clean up empty elements and filter
    $sizes = array_filter($sizes);
    if (empty($sizes)) {
        $sizes = ['All Size'];
    }
@endphp

<!-- Core Premium Checkout Section -->
<section class="min-h-screen pt-28 pb-20 bg-slate-50/50 text-slate-800 relative overflow-hidden" x-data="checkoutApp()">
    <!-- Subtle Decorative Background Details -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-gradient-to-b from-blue-50/50 to-transparent rounded-full blur-[100px] -z-10"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-slate-100 rounded-full blur-[80px] -z-10"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-16">
        <!-- Back Navigation & Header -->
        <div class="mb-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 reveal-up">
            <div class="space-y-1.5">
                <a href="{{ route('home') }}#products" class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 text-xs font-bold uppercase tracking-wider transition-colors group">
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Kembali Ke Katalog
                </a>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight font-display mt-1">
                    Detail <span class="text-blue-600">Pemesanan</span>
                </h1>
            </div>
            <!-- Progress Steps Indicator -->
            <div class="flex items-center gap-3 bg-white border border-slate-200/80 rounded-2xl px-5 py-3 shrink-0 shadow-sm">
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[10px] font-black flex items-center justify-center">1</span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-700">Isi Formulir</span>
                </div>
                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-slate-100 text-slate-400 text-[10px] font-black flex items-center justify-center" :class="state !== 'form' ? 'bg-blue-600 text-white' : ''">2</span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400" :class="state !== 'form' ? 'text-slate-700' : ''">Bayar Lunas</span>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-12 items-start">
            <!-- Left Side: Interactive Product Summary Card (Col span 5) -->
            <div class="lg:col-span-5 space-y-6 reveal-up">
                <div class="bg-white border border-slate-200/60 rounded-[2rem] p-6 md:p-8 shadow-[0_4px_25px_rgba(15,23,42,0.02)] relative overflow-hidden group">
                    
                    <!-- Product Category Badge -->
                    <div class="flex justify-between items-start mb-6">
                        <span class="text-[9px] font-bold uppercase tracking-wider bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg border border-blue-100/50">
                            {{ $product->category->name ?? 'Kaos Kaki Premium' }}
                        </span>
                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Produk Premium</span>
                    </div>

                    <!-- Image Showcase -->
                    <div class="w-full aspect-[4/3] rounded-2xl overflow-hidden bg-slate-50 border border-slate-100 mb-6 relative">
                        @if($product->image)
                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="400" height="300" loading="lazy" class="w-full h-full object-cover group-hover:scale-103 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="space-y-3.5">
                        <h2 class="text-xl font-bold font-display tracking-tight text-slate-800 leading-snug">
                            {{ $product->name }}
                        </h2>
                        <p class="text-xs md:text-sm text-slate-500 font-normal leading-relaxed">
                            {{ $product->description ?? 'Grosir kaos kaki premium rajut komputerisasi dengan material katun tebal, nyaman, dan awet dipakai harian.' }}
                        </p>
                    </div>

                    <!-- Reactive Total Pricing Calculator Card -->
                    <div class="mt-8 pt-6 border-t border-slate-100 space-y-4">
                        <div class="flex justify-between items-center text-xs text-slate-500">
                            <span>Harga Satuan (Pcs)</span>
                            <span class="font-bold text-slate-800">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs text-slate-500">
                            <span>Kuantitas Pembelian</span>
                            <span class="font-bold text-slate-800" x-text="qty + ' Pcs'"></span>
                        </div>
                        <div class="border-t border-slate-100 pt-4 flex justify-between items-end">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Pembayaran</span>
                            <span class="text-xl md:text-2xl font-black text-blue-600 font-display" x-text="'Rp ' + Number({{ $product->price }} * qty).toLocaleString('id-ID')"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Checkout / Transaction Details Form (Col span 7) -->
            <div class="lg:col-span-7 reveal-up">
                <!-- Main Form State -->
                <div x-show="state === 'form'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-4" class="bg-white border border-slate-200/60 rounded-[2.5rem] p-6 md:p-10 shadow-[0_4px_25px_rgba(15,23,42,0.02)] space-y-6">
                    <div>
                        <h3 class="text-lg font-bold uppercase font-display tracking-wider text-slate-800">Formulir Pengiriman</h3>
                        <p class="text-xs text-slate-400 mt-1">Lengkapi data Anda dengan benar untuk keperluan pengiriman ekspedisi dan faktur digital.</p>
                    </div>

                    <form @submit.prevent="submitForm()" class="space-y-5">
                        <!-- Input Nama -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Nama Lengkap Penerima</label>
                            <input type="text" x-model="name" required class="w-full bg-slate-50/50 border border-slate-200/80 rounded-xl px-4 py-3.5 text-xs md:text-sm font-semibold text-slate-800 outline-none focus:border-blue-600 focus:bg-white focus:ring-1 focus:ring-blue-600/20 transition-all placeholder-slate-400" placeholder="Budi Santoso">
                        </div>

                        <!-- Input WhatsApp -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Nomor WhatsApp Aktif</label>
                            <input type="text" x-model="phone" required class="w-full bg-slate-50/50 border border-slate-200/80 rounded-xl px-4 py-3.5 text-xs md:text-sm font-semibold text-slate-800 outline-none focus:border-blue-600 focus:bg-white focus:ring-1 focus:ring-blue-600/20 transition-all placeholder-slate-400" placeholder="08xxxxxxxxxx">
                        </div>

                        <!-- Input Quantity, Size & Branch Info -->
                        <div class="grid sm:grid-cols-3 gap-5">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Jumlah Order (Pcs)</label>
                                <input type="number" x-model.number="qty" min="1" required class="w-full bg-slate-50/50 border border-slate-200/80 rounded-xl px-4 py-3.5 text-xs md:text-sm font-black text-slate-800 outline-none focus:border-blue-600 focus:bg-white focus:ring-1 focus:ring-blue-600/20 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Pilih Ukuran (Size)</label>
                                <div class="relative">
                                    <select x-model="selectedSize" class="w-full bg-slate-50/50 border border-slate-200/80 rounded-xl px-4 py-3.5 text-xs md:text-sm font-bold text-slate-800 outline-none focus:border-blue-600 focus:bg-white focus:ring-1 focus:ring-blue-600/20 transition-all appearance-none">
                                        @foreach($sizes as $size)
                                            <option value="{{ $size }}">{{ $size }}</option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Cabang Pengirim</label>
                                <div class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-xs md:text-sm font-bold text-slate-600 flex items-center justify-between">
                                    <span class="truncate">Tangerang (Pusat)</span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0 ml-2"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Input Alamat -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Alamat Kirim Lengkap</label>
                            <textarea x-model="address" rows="3" required class="w-full bg-slate-50/50 border border-slate-200/80 rounded-xl px-4 py-3.5 text-xs md:text-sm font-semibold text-slate-800 outline-none focus:border-blue-600 focus:bg-white focus:ring-1 focus:ring-blue-600/20 transition-all resize-none placeholder-slate-400" placeholder="Jl. Raya Pasar Kemis No. 10, Kel. Sindangsari, Kec. Pasar Kemis, Kab. Tangerang, Banten"></textarea>
                        </div>

                        <!-- Input Catatan -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest">Catatan Tambahan (Opsional)</label>
                            <input type="text" x-model="notes" class="w-full bg-slate-50/50 border border-slate-200/80 rounded-xl px-4 py-3.5 text-xs md:text-sm font-semibold text-slate-800 outline-none focus:border-blue-600 focus:bg-white focus:ring-1 focus:ring-blue-600/20 transition-all placeholder-slate-400" placeholder="Contoh: Titip tetangga sebelah rumah / packing kayu">
                        </div>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
                            <button type="submit" :disabled="loading" class="w-full py-4 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white rounded-2xl text-xs md:text-sm font-bold uppercase tracking-wider shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 active:scale-98">
                                <svg class="w-5 h-5 animate-spin" x-show="loading" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span x-text="loading ? 'Memproses...' : 'Lanjutkan Ke Pembayaran'"></span>
                            </button>

                            <button type="button" @click="addToCart()" :disabled="cartLoading" class="w-full py-4 bg-slate-100 hover:bg-slate-200 disabled:opacity-50 text-slate-700 rounded-2xl text-xs md:text-sm font-bold uppercase tracking-wider transition-all flex items-center justify-center gap-2 active:scale-98">
                                <svg class="w-5 h-5 animate-spin" x-show="cartLoading" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span>Tambah Ke Keranjang</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Simulation Midtrans Gateway Panel State (Shown when state is 'mock_payment') -->
                <div x-show="state === 'mock_payment'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-4" class="bg-slate-900 border border-slate-800 rounded-[2.5rem] p-6 md:p-10 shadow-xl space-y-6 max-w-xl mx-auto text-white">
                    <div class="text-center space-y-2">
                        <span class="inline-block text-[10px] font-black uppercase tracking-[0.25em] bg-blue-500/20 text-[#00C9FF] px-4 py-2 rounded-full border border-blue-500/25">Midtrans Sandbox Simulator</span>
                        <h4 class="text-xl font-bold tracking-wide uppercase font-display">Virtual Account Transfer</h4>
                        <p class="text-xs text-slate-400 font-medium leading-relaxed">Pengujian transaksi instan gerbang pembayaran Midtrans tanpa dana riil.</p>
                    </div>

                    <!-- Sleek Virtual Card design -->
                    <div class="bg-white/5 border border-white/10 rounded-2.5xl p-6 space-y-4 relative overflow-hidden">
                        <div class="absolute -bottom-10 -right-10 w-28 h-28 bg-[#00C9FF]/10 rounded-full blur-2xl"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider font-light">Merchant</span>
                            <span class="text-xs font-bold text-white uppercase tracking-wider">SDM Pusat Kaos Kaki Socks</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider font-light">Tagihan ID</span>
                            <span class="text-xs font-mono text-blue-300 font-bold" x-text="'ORD-' + orderId"></span>
                        </div>
                        <div class="border-t border-white/5 pt-4 flex justify-between items-center">
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider font-light">Total Pembayaran</span>
                            <span class="text-xl font-black text-[#00C9FF]" x-text="'Rp ' + Number(totalPrice).toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <div class="space-y-4 text-slate-800">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Pilih Bank Simulasi</label>
                            <div class="relative">
                                <select class="w-full bg-white border border-slate-700 rounded-xl px-4 py-3.5 text-xs md:text-sm font-bold outline-none appearance-none transition-colors">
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
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Nomor Rekening Virtual</label>
                            <div class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-4 font-mono text-xs md:text-sm font-black text-[#00C9FF] flex justify-between items-center border-dashed">
                                <span class="tracking-widest">88012081234567890</span>
                                <span class="text-[10px] uppercase tracking-widest bg-[#00C9FF]/20 text-[#00C9FF] px-3 py-1.5 rounded font-sans font-black shadow-sm cursor-pointer hover:bg-[#00C9FF]/30 transition-colors">Copy</span>
                            </div>
                        </div>
                    </div>

                    <button @click="confirmPayment()" :disabled="loading" class="w-full py-4.5 bg-[#00C9FF] hover:bg-[#00b0e0] text-slate-950 rounded-2xl text-xs md:text-sm font-black uppercase tracking-wider flex items-center justify-center gap-2.5 transition-all shadow-lg shadow-[#00C9FF]/20 active:scale-98">
                        <svg class="w-5 h-5 animate-spin" x-show="loading" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="loading ? 'Memproses VA Transfer...' : 'Selesaikan Pembayaran'"></span>
                    </button>
                </div>

                <!-- Transaction Success Showcase State -->
                <div x-show="state === 'success'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-4" class="bg-white border border-slate-100 rounded-[2.5rem] p-8 md:p-12 shadow-[0_8px_30px_rgba(0,0,0,0.02)] text-center space-y-6 max-w-xl mx-auto">
                    <div class="w-20 h-20 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mx-auto border border-emerald-100 shadow-sm shadow-emerald-100/50">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="space-y-2">
                        <span class="text-[9px] font-black uppercase tracking-[0.25em] bg-emerald-50 text-emerald-700 px-3.5 py-1.5 rounded-full border border-emerald-200/50 inline-block">Pembayaran Sukses</span>
                        <h4 class="text-2xl font-black font-display uppercase tracking-tight text-slate-800 pt-2">Terima Kasih Atas Pembelian Anda!</h4>
                        <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed font-normal">Pembayaran Anda telah sukses diverifikasi oleh sistem pembayaran otomatis kami.</p>
                    </div>

                    <!-- Receipt Details Box -->
                    <div class="bg-slate-50/50 border border-slate-100 rounded-2xl p-6 text-left space-y-3.5 font-light">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Penerima</span>
                            <span class="font-bold text-slate-800 text-xs" x-text="name"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Order ID</span>
                            <span class="font-mono font-bold text-blue-600 text-xs" x-text="'ORD-' + orderId"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Item</span>
                            <span class="font-bold text-slate-800 text-xs">{{ $product->name }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Jumlah</span>
                            <span class="font-bold text-slate-800 text-xs" x-text="qty + ' Pcs'"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs" x-show="selectedSize">
                            <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px]">Ukuran</span>
                            <span class="font-bold text-slate-800 text-xs" x-text="selectedSize"></span>
                        </div>
                        <div class="border-t border-slate-200/60 pt-3.5 flex justify-between items-center text-xs">
                            <span class="text-slate-500 uppercase tracking-wider font-extrabold text-[9px]">Total Terbayar</span>
                            <span class="text-base font-black text-blue-600" x-text="'Rp ' + Number(totalPrice).toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <div class="pt-4 flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('home') }}" class="flex-1 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold uppercase tracking-wider transition-all flex items-center justify-center gap-2">
                            Kembali Ke Home
                        </a>
                        <a href="{{ route('home') }}#products" class="flex-1 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                            Belanja Lagi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Include script block for checkout operations -->
<script>
    function checkoutApp() {
        return {
            state: 'form', // 'form', 'mock_payment', 'success'
            loading: false,
            cartLoading: false,
            
            name: '{{ Auth::user()->name }}',
            phone: '{{ Auth::user()->phone ?? '' }}',
            qty: 1,
            selectedSize: '{{ $sizes[0] ?? "All Size" }}',
            address: '{{ Auth::user()->orders()->latest()->first()?->customer_address ?? '' }}',
            notes: '',

            // Transaction Data
            orderId: null,
            totalPrice: 0,

            addToCart() {
                if (this.qty < 1) {
                    alert('Kuantitas pesanan minimal adalah 1 pcs!');
                    return;
                }
                
                this.cartLoading = true;

                fetch('{{ route('cart.add') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_id: {{ $product->id }},
                        quantity: this.qty,
                        size: this.selectedSize,
                        notes: this.notes
                    })
                })
                .then(res => res.json())
                .then(data => {
                    this.cartLoading = false;
                    
                    if (data.success) {
                        alert(data.message);
                        window.location.href = '{{ route('user.orders') }}';
                    } else {
                        alert(data.message || 'Gagal menambahkan ke keranjang.');
                    }
                })
                .catch(err => {
                    this.cartLoading = false;
                    alert('Gagal tersambung ke server. Silakan periksa koneksi internet Anda.');
                });
            },

            submitForm() {
                if (this.qty < 1) {
                    alert('Kuantitas pesanan minimal adalah 1 pcs!');
                    return;
                }
                
                this.totalPrice = this.qty * {{ (float) $product->price }};
                this.loading = true;

                fetch('/api/checkout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_id: {{ $product->id }},
                        quantity: this.qty,
                        size: this.selectedSize,
                        customer_name: this.name,
                        customer_phone: this.phone,
                        customer_address: this.address,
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
                            // If Dummy Keys are active in .env, trigger Simulator panel
                            this.state = 'mock_payment';
                        } else {
                            // If Real Midtrans Keys are configured, open the gorgeous Midtrans Snap JS checkout dialog
                            if (typeof snap !== 'undefined') {
                                snap.pay(data.snap_token, {
                                    onSuccess: (result) => {
                                        this.confirmRealPayment();
                                    },
                                    onPending: (result) => {
                                        alert('Transaksi tertunda! Harap segera bayar Virtual Account Anda.');
                                    },
                                    onError: (result) => {
                                        alert('Transaksi gagal! Silakan periksa kembali saldo atau kartu Anda.');
                                    }
                                });
                            } else {
                                // Redirect fallback if snap.js hasn't loaded
                                window.location.href = data.redirect_url;
                            }
                        }
                    } else {
                        alert(data.message || 'Gagal melanjutkan checkout.');
                    }
                })
                .catch(err => {
                    this.loading = false;
                    alert('Gagal tersambung ke server. Silakan periksa koneksi internet Anda.');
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
</script>

<style>
    @keyframes pulse-soft {
        0%, 100% { opacity: 0.8; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.03); }
    }
    .animate-pulse-soft {
        animation: pulse-soft 10s infinite ease-in-out;
    }
    @keyframes reveal-up {
        from { opacity: 0; transform: translateY(24px); filter: blur(4px); }
        to { opacity: 1; transform: translateY(0); filter: blur(0); }
    }
    .reveal-up {
        animation: reveal-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
</style>

@include('partials.footer')
@endsection
