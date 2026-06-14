<!-- Top Info Bar (scrolls away naturally) -->
<div class="bg-slate-50 text-slate-600 py-2 px-6 text-[10px] font-semibold tracking-[0.1em] text-center border-b border-slate-200/50 uppercase relative z-[100]">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <span class="hidden md:inline-flex items-center gap-2 text-slate-400">
            <svg class="w-3.5 h-3.5 text-blue-brand" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
            Tangerang &bull; Indonesia
        </span>
        <span class="flex items-center gap-1.5 justify-center w-full md:w-auto text-slate-500">
            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
            Grosir & Retail &bull; Mesin Kaos Kaki &bull; Harga Pabrik
        </span>
        <a href="https://wa.me/6281234567890" target="_blank" class="hidden md:inline-flex items-center gap-1.5 hover:text-blue-brand transition-colors font-bold text-blue-brand">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.03L.789 23.654l4.768-1.449A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75c-2.156 0-4.154-.675-5.803-1.823l-.416-.27-2.828.86.876-2.737-.296-.44A9.72 9.72 0 012.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75z"/></svg>
            WhatsApp Admin
        </a>
    </div>
</div>

<!-- Navbar (fixed at top on scroll) -->
<nav x-data="{ 
         mobileOpen: false, 
         scrolled: false, 
         notifOpen: false, 
         profileOpen: false,
         notifications: [],
         unreadCount: 0,
         loadingNotif: false,
         fetchNotifications() {
             this.loadingNotif = true;
             fetch('{{ route('user.notifications') }}')
                 .then(res => res.json())
                 .then(data => {
                     this.notifications = data.notifications;
                     this.unreadCount = data.unread_count;
                     this.loadingNotif = false;
                 })
                 .catch(() => this.loadingNotif = false);
         },
         markAllRead() {
             fetch('{{ route('user.notifications.readAll') }}', {
                 method: 'POST',
                 headers: {
                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                     'Content-Type': 'application/json'
                 }
             })
             .then(() => {
                 this.unreadCount = 0;
                 this.notifications.forEach(n => n.read = true);
             });
         },
         markRead(id, orderId) {
             fetch('/api/user/notifications/' + id + '/read', {
                 method: 'POST',
                 headers: {
                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                     'Content-Type': 'application/json'
                 }
             })
             .then(() => {
                 this.notifications = this.notifications.map(n => n.id === id ? {...n, read: true} : n);
                 if (this.unreadCount > 0) this.unreadCount--;
                 if (orderId) {
                     window.location.href = '/pesanan-saya/' + orderId;
                 }
             });
         }
     }" 
     x-init="
         window.addEventListener('scroll', () => { scrolled = window.scrollY > 40 });
         @auth
             fetchNotifications();
             // Poll notifications every 30 seconds for live updates
             setInterval(() => { fetchNotifications() }, 30000);
         @endauth
     "
     :class="scrolled ? 'fixed top-0 shadow-md' : 'sticky top-0 shadow-sm'"
     class="w-full z-[100] px-6 md:px-16 py-3 bg-white/95 backdrop-blur-lg border-b border-slate-100 transition-all duration-300">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <!-- Logo Brand -->
        <a wire:navigate href="{{ route('home') }}" class="group flex items-center gap-2.5">
            <img src="{{ asset('images/logo_sdm.png') }}" alt="SDM Pusat Kaos Kaki Logo" width="40" height="40" class="w-10 h-10 rounded-lg object-contain bg-white shadow-sm border border-slate-100 p-0.5 group-hover:scale-105 transition-transform">
            <div class="flex flex-col">
                <span class="text-base md:text-lg font-black tracking-tight text-slate-800 uppercase font-display leading-tight">SDM Pusat Kaos Kaki</span>
                <span class="text-[8px] font-bold tracking-[0.2em] uppercase text-slate-400 leading-none">Pusat Kaos Kaki</span>
            </div>
        </a>

        <!-- Desktop Nav Links -->
        <div class="hidden lg:flex gap-7 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
            <a wire:navigate href="{{ route('home') }}" class="hover:text-blue-brand transition-all relative group py-1.5 {{ request()->routeIs('home') ? 'text-blue-brand' : '' }}">
                Beranda
                <span class="absolute -bottom-0.5 left-0 w-0 h-0.5 bg-blue-brand transition-all duration-300 rounded-full {{ request()->routeIs('home') ? 'w-full' : 'group-hover:w-full' }}"></span>
            </a>
            <a wire:navigate href="{{ route('about') }}" class="hover:text-blue-brand transition-all relative group py-1.5 {{ request()->routeIs('about') ? 'text-blue-brand' : '' }}">
                Tentang Kami
                <span class="absolute -bottom-0.5 left-0 w-0 h-0.5 bg-blue-brand transition-all duration-300 rounded-full {{ request()->routeIs('about') ? 'w-full' : 'group-hover:w-full' }}"></span>
            </a>
            <a wire:navigate href="{{ route('products') }}" class="hover:text-blue-brand transition-all relative group py-1.5 {{ request()->routeIs('products') ? 'text-blue-brand' : '' }}">
                Produk
                <span class="absolute -bottom-0.5 left-0 w-0 h-0.5 bg-blue-brand transition-all duration-300 rounded-full {{ request()->routeIs('products') ? 'w-full' : 'group-hover:w-full' }}"></span>
            </a>
            <a wire:navigate href="{{ route('gallery') }}" class="hover:text-blue-brand transition-all relative group py-1.5 {{ request()->routeIs('gallery') ? 'text-blue-brand' : '' }}">
                Galeri
                <span class="absolute -bottom-0.5 left-0 w-0 h-0.5 bg-blue-brand transition-all duration-300 rounded-full {{ request()->routeIs('gallery') ? 'w-full' : 'group-hover:w-full' }}"></span>
            </a>
            <a wire:navigate href="{{ route('reseller') }}" class="hover:text-blue-brand transition-all relative group py-1.5 {{ request()->routeIs('reseller') ? 'text-blue-brand' : '' }}">
                Reseller
                <span class="absolute -bottom-0.5 left-0 w-0 h-0.5 bg-blue-brand transition-all duration-300 rounded-full {{ request()->routeIs('reseller') ? 'w-full' : 'group-hover:w-full' }}"></span>
            </a>

            @auth
            <a href="{{ route('user.orders') }}" class="hover:text-blue-brand transition-all relative group py-1.5 {{ request()->routeIs('user.orders*') ? 'text-blue-brand' : '' }} inline-flex items-center gap-1">
                Pesanan Saya
                @if(($cartCount = Auth::user()->carts()->count()) > 0)
                    <span class="bg-blue-brand text-white text-[8px] font-black px-1.5 py-0.5 rounded-full leading-none">{{ $cartCount }}</span>
                @endif
                <span class="absolute -bottom-0.5 left-0 w-0 h-0.5 bg-blue-brand transition-all duration-300 rounded-full {{ request()->routeIs('user.orders*') ? 'w-full' : 'group-hover:w-full' }}"></span>
            </a>
            @endauth
        </div>

        <!-- Right Side CTA and Auth -->
        <div class="flex items-center gap-3">
            <!-- WA Contact -->
            <a href="https://wa.me/6281234567890?text=Halo%20SDM%20%26%20NGR,%20saya%20ingin%20bertanya" 
               target="_blank"
               class="relative group overflow-hidden bg-[#25D366] text-white px-4 py-2 rounded-xl text-[10px] font-bold uppercase tracking-wider transition-all hover:shadow-lg hover:shadow-[#25D366]/25 hidden sm:inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                <span>Hubungi</span>
            </a>

            @auth
                <!-- Notification Bell -->
                <div class="relative" @click.away="notifOpen = false">
                    <button @click="notifOpen = !notifOpen" 
                            class="relative p-2.5 text-slate-500 hover:text-blue-brand hover:bg-slate-50 rounded-xl transition-all duration-200">
                        <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                        <template x-if="unreadCount > 0">
                            <span class="absolute top-1.5 right-1.5 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-rose-500 text-[8px] font-black text-white items-center justify-center" x-text="unreadCount"></span>
                            </span>
                        </template>
                    </button>

                    <!-- Notifications Dropdown (Premium Styling) -->
                    <div x-show="notifOpen" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-2"
                         class="absolute right-0 mt-2 w-80 md:w-96 bg-white rounded-2xl border border-slate-100 shadow-xl z-[200] overflow-hidden">
                        
                        <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                            <span class="font-bold text-slate-800 text-sm tracking-tight font-display">Notifikasi</span>
                            <template x-if="unreadCount > 0">
                                <button @click="markAllRead()" class="text-[10px] font-bold uppercase tracking-wider text-blue-brand hover:text-blue-700 transition-colors">Tandai semua dibaca</button>
                            </template>
                        </div>

                        <div class="max-h-[350px] overflow-y-auto divide-y divide-slate-50">
                            <template x-if="loadingNotif">
                                <div class="p-8 text-center text-slate-400 text-xs">Loading...</div>
                            </template>
                            <template x-if="!loadingNotif && notifications.length === 0">
                                <div class="p-8 text-center text-slate-400 flex flex-col items-center gap-2">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                    <p class="text-xs font-semibold">Belum ada notifikasi</p>
                                </div>
                            </template>
                            <template x-for="notif in notifications" :key="notif.id">
                                <div @click="markRead(notif.id, notif.order_id)" 
                                     :class="notif.read ? 'bg-white hover:bg-slate-50/30' : 'bg-blue-50/20 hover:bg-blue-50/40 border-l-2 border-blue-500'"
                                     class="p-4 cursor-pointer transition-colors duration-150 flex flex-col gap-1 text-left">
                                    <div class="flex justify-between items-start gap-2">
                                        <span class="font-bold text-xs text-slate-800" x-text="notif.title"></span>
                                        <span class="text-[9px] font-medium text-slate-400 whitespace-nowrap" x-text="notif.created_at"></span>
                                    </div>
                                    <p class="text-slate-600 text-[11px] leading-relaxed" x-text="notif.message"></p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- User Profile Dropdown -->
                <div class="relative" @click.away="profileOpen = false">
                    <button @click="profileOpen = !profileOpen" 
                            class="flex items-center gap-2 pl-2.5 pr-3 py-1.5 hover:bg-slate-50 border border-slate-100 rounded-xl transition-all duration-200">
                        <div class="w-7 h-7 rounded-lg bg-gradient-to-tr from-blue-brand to-indigo-600 flex items-center justify-center text-white font-bold text-xs uppercase shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="text-xs font-bold text-slate-700 max-w-[80px] truncate hidden md:inline">{{ explode(' ', Auth::user()->name)[0] }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                    </button>

                    <!-- Profile Dropdown Menu -->
                    <div x-show="profileOpen" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-2"
                         class="absolute right-0 mt-2 w-52 bg-white rounded-2xl border border-slate-100 shadow-xl z-[200] overflow-hidden py-1">
                        
                        <div class="px-4 py-3 border-b border-slate-100 text-left bg-slate-50/30">
                            <p class="text-xs font-black text-slate-800 leading-tight">{{ Auth::user()->name }}</p>
                            <p class="text-[9px] font-semibold text-slate-400 truncate mt-0.5">{{ Auth::user()->email }}</p>
                        </div>

                        <a href="{{ route('user.orders') }}" class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:text-blue-brand hover:bg-slate-50/50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            Pesanan Saya
                        </a>

                        <form method="POST" action="{{ route('user.logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50/40 text-left transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <!-- Guest Login Button -->
                <a href="{{ route('user.login') }}" 
                   class="inline-flex items-center gap-1.5 border border-slate-200 hover:border-blue-brand/30 hover:bg-slate-50 text-slate-700 px-4 py-2 rounded-xl text-[10px] font-bold uppercase tracking-wider transition-all duration-200">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    <span>Masuk</span>
                </a>
            @endauth

            <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 text-slate-500 hover:text-blue-brand transition-colors">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileOpen" x-cloak x-transition class="lg:hidden bg-white mt-3 rounded-xl p-5 shadow-lg border border-slate-100">
        <div class="flex flex-col gap-1 text-sm font-semibold uppercase tracking-wider">
            <a wire:navigate href="{{ route('home') }}" @click="mobileOpen=false" class="py-2.5 px-3 rounded-lg text-slate-600 hover:text-blue-brand hover:bg-blue-50 {{ request()->routeIs('home') ? 'text-blue-brand bg-blue-50' : '' }}">Beranda</a>
            <a wire:navigate href="{{ route('about') }}" @click="mobileOpen=false" class="py-2.5 px-3 rounded-lg text-slate-600 hover:text-blue-brand hover:bg-blue-50 {{ request()->routeIs('about') ? 'text-blue-brand bg-blue-50' : '' }}">Tentang Kami</a>
            <a wire:navigate href="{{ route('products') }}" @click="mobileOpen=false" class="py-2.5 px-3 rounded-lg text-slate-600 hover:text-blue-brand hover:bg-blue-50 {{ request()->routeIs('products') ? 'text-blue-brand bg-blue-50' : '' }}">Produk</a>
            <a wire:navigate href="{{ route('gallery') }}" @click="mobileOpen=false" class="py-2.5 px-3 rounded-lg text-slate-600 hover:text-blue-brand hover:bg-blue-50 {{ request()->routeIs('gallery') ? 'text-blue-brand bg-blue-50' : '' }}">Galeri</a>
            <a wire:navigate href="{{ route('reseller') }}" @click="mobileOpen=false" class="py-2.5 px-3 rounded-lg text-slate-600 hover:text-blue-brand hover:bg-blue-50 {{ request()->routeIs('reseller') ? 'text-blue-brand bg-blue-50' : '' }}">Reseller</a>

            @auth
            <a href="{{ route('user.orders') }}" @click="mobileOpen=false" class="py-2.5 px-3 rounded-lg text-slate-600 hover:text-blue-brand hover:bg-blue-50 {{ request()->routeIs('user.orders*') ? 'text-blue-brand bg-blue-50' : '' }} flex items-center justify-between">
                <span>Pesanan Saya</span>
                @if(($cartCount = Auth::user()->carts()->count()) > 0)
                    <span class="bg-blue-brand text-white text-[9px] font-black px-2 py-0.5 rounded-full">{{ $cartCount }}</span>
                @endif
            </a>
            <form method="POST" action="{{ route('user.logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full text-left py-2.5 px-3 rounded-lg text-rose-600 hover:bg-rose-50 transition-all font-semibold uppercase tracking-wider">Keluar</button>
            </form>
            @else
            <a href="{{ route('user.login') }}" @click="mobileOpen=false" class="py-2.5 px-3 rounded-lg text-blue-brand hover:bg-blue-50">Masuk / Daftar</a>
            @endauth
            <a href="https://wa.me/6281234567890" target="_blank" @click="mobileOpen=false" class="mt-2 bg-[#25D366] text-white py-3 rounded-lg text-center text-xs tracking-wider flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                Hubungi WhatsApp
            </a>
        </div>
    </div>
</nav>
