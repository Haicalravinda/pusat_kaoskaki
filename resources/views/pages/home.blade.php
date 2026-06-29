@extends('layouts.app')

@section('title', 'Produsen & Distributor Kaos Kaki | SDM Pusat Kaos Kaki')

@push('styles')
    @vite(['resources/css/pages/home.css'])
@endpush

@section('content')
    @include('partials.navbar')
    @include('partials.hero')

    <!-- Mini About Section (Cleaner & Modern) -->
    <section class="py-24 md:py-32 bg-white relative overflow-hidden">
        <!-- Elegant Background Visual Details -->
        <div
            class="absolute top-1/2 left-0 w-[500px] h-[500px] bg-blue-50/40 rounded-full blur-[120px] -translate-y-1/2 -translate-x-1/2 -z-10">
        </div>
        <div class="absolute bottom-10 right-0 w-[400px] h-[400px] bg-slate-50 rounded-full blur-[100px] -z-10"></div>

        <div class="max-w-7xl mx-auto px-6 md:px-16 grid lg:grid-cols-12 gap-16 items-center">
            <!-- Text Content -->
            <div class="lg:col-span-6 space-y-6 reveal-up text-center lg:text-left">
                <span
                    class="inline-block text-[10px] md:text-xs font-bold tracking-[0.25em] text-blue-600 uppercase bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-100/50">Mengenal
                    Kami</span>
                <h2
                    class="text-3xl md:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight font-display leading-tight">
                    PABRIK KAOS KAKI<br>
                    <span class="text-blue-600">DESAIN KOMPUTERISASI</span>
                </h2>
                <p class="text-sm md:text-base text-slate-500 font-normal leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Kami merupakan produsen utama kaos kaki dengan teknologi rajut terkomputerisasi presisi tinggi. Berpusat
                    di Tangerang, Banten, dan melayani pengiriman grosir maupun retail ke seluruh Indonesia.
                </p>
                <div class="pt-4 flex justify-center lg:justify-start gap-4">
                    <a wire:navigate href="{{ route('about') }}"
                        class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-6 py-3.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all shadow-sm">
                        Selengkapnya Tentang Kami
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <!-- Interactive Image Grid -->
            <div class="lg:col-span-6 grid grid-cols-2 gap-6 mt-8 lg:mt-0 relative">
                <!-- Floating design block -->
                <div
                    class="absolute -top-6 -left-6 w-16 h-16 bg-blue-50 border border-blue-100 rounded-2xl -z-10 hidden md:block">
                </div>
                <div
                    class="rounded-[2rem] overflow-hidden aspect-[4/5] shadow-[0_4px_30px_rgba(15,23,42,0.04)] border border-slate-100 hover:scale-102 transition-transform duration-500 bg-slate-50">
                    <img src="{{ asset('images/dalam1.png') }}" width="300" height="375" loading="lazy"
                        class="w-full h-full object-cover" alt="Inside Warehouse">
                </div>
                <div
                    class="rounded-[2rem] overflow-hidden aspect-[4/5] shadow-[0_4px_30px_rgba(15,23,42,0.04)] border border-slate-100 hover:scale-102 transition-transform duration-500 mt-10 bg-slate-50">
                    <img src="{{ asset('images/dalam2.png') }}" width="300" height="375" loading="lazy"
                        class="w-full h-full object-cover" alt="Socks Display">
                </div>
            </div>
        </div>
    </section>

    <!-- Hot Categories Showcase -->
    <section class="py-24 md:py-32 bg-slate-50/50 border-t border-b border-slate-200/50 relative">
        <div class="max-w-7xl mx-auto px-6 md:px-16 space-y-12">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                <div class="space-y-3">
                    <span
                        class="inline-block text-[10px] md:text-xs font-bold tracking-[0.25em] text-blue-600 uppercase bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-100/50">Produk
                        Unggulan</span>
                    <h2
                        class="text-3xl md:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight font-display leading-tight">
                        KATEGORI UTAMA
                    </h2>
                </div>
                <a wire:navigate href="{{ route('products') }}"
                    class="inline-flex items-center gap-2.5 group text-xs font-bold uppercase tracking-wider text-slate-800 hover:text-blue-600 transition-colors">
                    Lihat Semua Kategori
                    <span
                        class="w-9 h-9 rounded-xl bg-white border border-slate-200/80 text-slate-700 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </a>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div
                    class="bg-white rounded-2xl p-7 border border-slate-200/60 shadow-[0_4px_20px_rgba(15,23,42,0.015)] hover:shadow-[0_12px_30px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div
                            class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6 border border-blue-100/50 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 font-display mb-2">Kaos Kaki Sekolah</h3>
                        <p class="text-xs text-slate-500 font-normal leading-relaxed mb-6">Desain rajut komputer presisi
                            logo sekolah SD, SMP, SMA, dan Pramuka.</p>
                    </div>
                    <a wire:navigate href="{{ route('products') }}"
                        class="text-[10px] font-bold text-blue-600 hover:text-blue-800 uppercase tracking-wider flex items-center gap-1">Selengkapnya
                        &rarr;</a>
                </div>
                <!-- Card 2 -->
                <div
                    class="bg-white rounded-2xl p-7 border border-slate-200/60 shadow-[0_4px_20px_rgba(15,23,42,0.015)] hover:shadow-[0_12px_30px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div
                            class="w-12 h-12 bg-slate-50 text-slate-800 rounded-xl flex items-center justify-center mb-6 border border-slate-200/80 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 font-display mb-2">Kaos Kaki Olahraga</h3>
                        <p class="text-xs text-slate-500 font-normal leading-relaxed mb-6">Bahan katun spandek tebal dan
                            nyaman, menyerap keringat optimal.</p>
                    </div>
                    <a wire:navigate href="{{ route('products') }}"
                        class="text-[10px] font-bold text-slate-800 hover:text-slate-950 uppercase tracking-wider flex items-center gap-1">Selengkapnya
                        &rarr;</a>
                </div>
                <!-- Card 3 -->
                <div
                    class="bg-white rounded-2xl p-7 border border-slate-200/60 shadow-[0_4px_20px_rgba(15,23,42,0.015)] hover:shadow-[0_12px_30px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between sm:col-span-2 lg:col-span-1">
                    <div>
                        <div
                            class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6 border border-blue-100/50 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 font-display mb-2">Kaos Kaki Kustom</h3>
                        <p class="text-xs text-slate-500 font-normal leading-relaxed mb-6">Kustomisasi desain, logo sekolah,
                            organisasi, atau merek Anda sendiri.</p>
                    </div>
                    <a wire:navigate href="{{ route('products') }}"
                        class="text-[10px] font-bold text-blue-600 hover:text-blue-800 uppercase tracking-wider flex items-center gap-1">Selengkapnya
                        &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    @include('partials.testimonials')

    <!-- Call to Action Reseller Banner (Premium Redesigned Split Grid) -->
    <section class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 md:px-16">
            <div
                class="bg-gradient-to-br from-slate-900 via-slate-950 to-slate-950 rounded-[3rem] p-10 md:p-16 text-white relative overflow-hidden shadow-[0_24px_60px_rgba(15,23,42,0.18)]">
                <!-- Premium Background Glowing Aura -->
                <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-500/10 rounded-full blur-[100px] -z-10"></div>
                <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-blue-600/10 rounded-full blur-[100px] -z-10"></div>

                <div class="grid lg:grid-cols-12 gap-12 items-center relative z-10">
                    <!-- Text Content -->
                    <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                        <span
                            class="inline-block text-[10px] font-extrabold tracking-[0.25em] uppercase text-[#00C9FF] bg-white/5 border border-white/10 px-4 py-2 rounded-full">Program
                            Kemitraan</span>
                        <h3
                            class="text-3xl md:text-4xl lg:text-5xl font-black font-display uppercase leading-tight tracking-tight">
                            Dapatkan Penghasilan Tambahan Menjadi Reseller</h3>
                        <p class="text-xs md:text-sm text-slate-300 font-light max-w-lg leading-relaxed mx-auto lg:mx-0">
                            Pendaftaran sangat mudah tanpa perlu login rumit. Hubungi kami via WhatsApp, pilih varian kaos
                            kaki dari katalog lengkap pabrik kami, dan langsung nikmati diskon grosir besar untuk
                            meningkatkan margin keuntungan bisnis Anda!
                        </p>
                        <div class="pt-4 flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                            <a wire:navigate href="{{ route('reseller') }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl text-[10px] font-bold tracking-wider uppercase transition-all shadow-md hover:-translate-y-0.5">
                                Info Program
                            </a>
                            <a href="https://wa.me/6281234567890?text=Halo%20SDM%20%26%20NGR,%20saya%20tertarik%20untuk%20bergabung%20menjadi%20reseller"
                                target="_blank"
                                class="bg-white/5 hover:bg-white/10 border border-white/10 text-white px-8 py-4 rounded-xl font-bold text-[10px] uppercase tracking-wider transition-all hover:-translate-y-0.5 inline-flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                                </svg>
                                Chat Admin
                            </a>
                        </div>
                    </div>

                    <!-- Beautiful Product Image Showcase -->
                    <div class="lg:col-span-5 relative hidden lg:block">
                        <div class="absolute -inset-4 bg-blue-500/10 rounded-[2.5rem] blur-xl"></div>
                        <div
                            class="relative rounded-[2rem] border border-white/10 overflow-hidden shadow-2xl bg-slate-900/60 p-2 hover:scale-102 transition-transform duration-500">
                            <img src="{{ asset('images/reseller_partnership.png') }}"
                                class="w-full aspect-square rounded-[1.5rem] object-cover shadow-lg"
                                alt="SDM Pusat Kaos Kaki Reseller Program">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection

@push('scripts')
    @vite(['resources/js/pages/home.js'])
@endpush