<!-- Reseller Section -->
<section id="reseller" class="py-20 md:py-28 bg-gradient-to-br from-slate-950 via-blue-950 to-indigo-950 relative overflow-hidden">
    <!-- Decorative Bright Orbs -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-500/10 rounded-full blur-[100px] animate-pulse-soft"></div>
    <div class="absolute -bottom-40 -right-40 w-80 h-80 bg-accent/10 rounded-full blur-[100px] animate-pulse-soft" style="animation-delay: 2.5s"></div>
    
    <div class="max-w-7xl mx-auto px-6 md:px-16 grid lg:grid-cols-12 gap-12 items-center relative z-10">
        <!-- Left Content (Col span 7) -->
        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
            <span class="text-[10px] md:text-xs font-bold tracking-[0.3em] text-accent uppercase bg-white/5 border border-white/10 px-3 py-1.5 rounded-full inline-block">Peluang Bisnis</span>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight uppercase font-display">
                GABUNG JADI<br><span class="text-accent">RESELLER KAMI</span>
            </h2>
            <p class="text-base md:text-lg text-slate-300 font-light leading-relaxed max-w-xl mx-auto lg:mx-0">
                Mulai usaha kaos kaki Anda bersama kami. Dapatkan harga grosir termurah langsung dari distributor pabrik dan nikmati margin keuntungan yang tinggi. Pendaftaran sangat mudah tanpa perlu login!
            </p>
            
            <!-- Benefits List with Cleaner Icons & Fonts -->
            <div class="grid sm:grid-cols-2 gap-5 text-left pt-2 max-w-xl mx-auto lg:mx-0">
                @php
                    $benefits = [
                        ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Harga Grosir Terendah', 'desc' => 'Potongan harga bersaing langsung untuk minimal order.'],
                        ['icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'title' => 'Stok Terjamin Aman', 'desc' => 'Gudang pusat kami di Tangerang & Bekasi selalu terisi.'],
                        ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Dukungan Pemasaran', 'desc' => 'Disediakan bahan promosi berupa foto & video katalog.'],
                        ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Pengiriman Fleksibel', 'desc' => 'Dukungan ekspedisi murah darat & laut untuk luar pulau.'],
                    ];
                @endphp
                @foreach($benefits as $b)
                <div class="flex items-start gap-3 group">
                    <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-accent/20 transition-all text-accent border border-white/5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $b['icon'] }}"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white tracking-tight">{{ $b['title'] }}</h4>
                        <p class="text-[11px] text-slate-400 mt-0.5 leading-relaxed">{{ $b['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="pt-4">
                <a href="https://wa.me/6281234567890?text=Halo%20SDM%20%26%20NGR,%20saya%20ingin%20mendaftar%20sebagai%20reseller.%0A%0ANama:%20%0AAlamat:%20%0ANo.%20HP:%20%0APlatform%20Jualan:%20" 
                   target="_blank"
                   class="inline-flex items-center gap-2 bg-[#25D366] text-white px-8 py-3.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-lg shadow-[#25D366]/20 hover:-translate-y-0.5 hover:shadow-xl transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.03L.789 23.654l4.768-1.449A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75c-2.156 0-4.154-.675-5.803-1.823l-.416-.27-2.828.86.876-2.737-.296-.44A9.72 9.72 0 012.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75z"/></svg>
                    Daftar Reseller via WA
                </a>
            </div>
        </div>

        <!-- Right Content (Col span 5) -->
        <div class="lg:col-span-5 relative mt-10 lg:mt-0" x-data="resellerForm()">
            <form 
                @submit.prevent="submitToWhatsApp()"
                class="bg-white/5 backdrop-blur-xl p-6 md:p-8 rounded-3xl border border-white/10 shadow-xl hover:scale-102 transition-transform duration-500"
            >
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-white font-display uppercase tracking-tight">Form Pendaftaran</h3>
                        <p class="text-[11px] text-slate-400 mt-1">Isi formulir pendaftaran cepat di bawah ini</p>
                    </div>
                    <div class="w-10 h-10 bg-accent rounded-xl flex items-center justify-center shadow-lg shadow-accent/20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="text-[9px] font-bold text-slate-300 uppercase tracking-widest block">Nama Lengkap</label>
                        <input type="text" x-model="name" required class="w-full bg-white/5 border border-white/10 rounded-lg py-2.5 px-3 text-xs text-white placeholder-slate-500 font-light outline-none focus:border-accent transition-colors" placeholder="Nama Pemilik Toko / Pendaftar">
                    </div>
                    
                    <div class="space-y-1.5">
                        <label class="text-[9px] font-bold text-slate-300 uppercase tracking-widest block">Nomor WhatsApp</label>
                        <input type="text" x-model="phone" required class="w-full bg-white/5 border border-white/10 rounded-lg py-2.5 px-3 text-xs text-white placeholder-slate-500 font-light outline-none focus:border-accent transition-colors" placeholder="08xxxxxxxxxx">
                    </div>
                    
                    <div class="space-y-1.5">
                        <label class="text-[9px] font-bold text-slate-300 uppercase tracking-widest block">Alamat Pengiriman</label>
                        <input type="text" x-model="address" required class="w-full bg-white/5 border border-white/10 rounded-lg py-2.5 px-3 text-xs text-white placeholder-slate-500 font-light outline-none focus:border-accent transition-colors" placeholder="Kota, Kecamatan, Provinsi">
                    </div>
                    
                    <div class="space-y-1.5">
                        <label class="text-[9px] font-bold text-slate-300 uppercase tracking-widest block">Media / Platform Jualan</label>
                        <input type="text" x-model="platform" required class="w-full bg-white/5 border border-white/10 rounded-lg py-2.5 px-3 text-xs text-white placeholder-slate-500 font-light outline-none focus:border-accent transition-colors" placeholder="Toko Fisik / Shopee / WA / IG">
                    </div>
                </div>

                <button 
                    type="submit"
                    class="w-full mt-6 py-3.5 bg-accent hover:opacity-90 active:scale-95 text-slate-950 font-bold rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-accent/20 flex items-center justify-center gap-2 transition-all"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.03L.789 23.654l4.768-1.449A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75c-2.156 0-4.154-.675-5.803-1.823l-.416-.27-2.828.86.876-2.737-.296-.44A9.72 9.72 0 012.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75z"/></svg>
                    Kirim Form & Daftar via WA
                </button>
                
                <div class="mt-6 pt-5 border-t border-white/10 flex items-center gap-3">
                    <div class="flex -space-x-2">
                        @for($i=1;$i<=3;$i++)
                            <div class="w-7 h-7 rounded-full bg-slate-800 border border-indigo-950 flex items-center justify-center text-[8px] font-bold text-white shadow-sm">A{{ $i }}</div>
                        @endfor
                    </div>
                    <span class="text-[10px] text-slate-400">100+ Mitra Agen Bergabung</span>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    if (typeof window.resellerForm === 'undefined') {
        window.resellerForm = function() {
            return {
                name: '',
                phone: '',
                address: '',
                platform: '',
                
                submitToWhatsApp() {
                    let message = `Halo SDM Pusat Kaos Kaki, saya ingin mendaftar sebagai reseller.\n\n` +
                                  `• Nama Lengkap: ${this.name}\n` +
                                  `• No. WhatsApp: ${this.phone}\n` +
                                  `• Alamat Kirim: ${this.address}\n` +
                                  `• Platform Jualan: ${this.platform}`;
                                  
                    let url = `https://wa.me/6281234567890?text=${encodeURIComponent(message)}`;
                    window.open(url, '_blank');
                }
            };
        }
    }
</script>
