<!-- About Section -->
<section id="about" class="py-20 md:py-28 px-6 md:px-16 relative bg-gradient-to-b from-white to-slate-50 overflow-hidden">
    <!-- Background visual assets -->
    <div class="absolute top-1/2 left-0 w-96 h-96 bg-blue-500/5 rounded-full blur-3xl -translate-y-1/2 -translate-x-1/2"></div>
    <div class="absolute bottom-10 right-0 w-80 h-80 bg-red-500/5 rounded-full blur-3xl translate-x-1/3"></div>

    <div class="max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-20 items-center">
            <!-- Text Content -->
            <div class="lg:col-span-6 space-y-6 reveal-up text-center lg:text-left">
                <span class="inline-block text-[10px] md:text-xs font-bold tracking-[0.25em] text-blue-brand uppercase bg-blue-50 px-3 py-1.5 rounded-full">Profil Usaha</span>
                
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold leading-tight text-slate-800 tracking-tight font-display">
                    Pabrik Kaos Kaki<br>
                    <span class="text-blue-brand">Desain Komputerisasi</span>
                </h2>
                
                <div class="space-y-4 text-slate-500 text-sm md:text-base font-light leading-relaxed max-w-xl mx-auto lg:mx-0">
                    <p>
                        <strong class="font-semibold text-slate-700">SDM Pusat Kaos Kaki</strong> adalah produsen dan distributor utama produk kaos kaki berkualitas tinggi dengan teknologi rajut terkomputerisasi (<em class="italic">Computerized Design</em>). 
                    </p>
                    <p>
                        Berpusat di <strong class="font-semibold text-slate-700">Perum Taman Walet, Sindangsari, Pasar Kemis, Tangerang, Banten</strong>. Kami siap menyuplai berbagai kebutuhan kaos kaki sekolah, olahraga, kantor, hingga pesanan khusus dengan desain kustom langsung dari pabrik berkualitas tinggi ke seluruh Indonesia.
                    </p>
                </div>

                <!-- Stats Row with Cleaner Layout -->
                <div class="grid grid-cols-3 gap-4 pt-6 max-w-lg mx-auto lg:mx-0 border-t border-slate-200/60">
                    <div>
                        <span class="text-2xl md:text-3xl font-extrabold text-slate-800 block font-display">500+</span>
                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest block mt-1">Model</span>
                    </div>
                    <div>
                        <span class="text-2xl md:text-3xl font-extrabold text-slate-800 block font-display">10K+</span>
                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest block mt-1">Mitra</span>
                    </div>
                    <div>
                        <span class="text-2xl md:text-3xl font-extrabold text-blue-brand block font-display">100%</span>
                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest block mt-1">Premium</span>
                    </div>
                </div>

                <!-- Key Features Checklist -->
                <div class="grid sm:grid-cols-2 gap-4 pt-6 text-left max-w-xl mx-auto lg:mx-0">
                    <div class="flex items-center gap-3 bg-white px-4 py-3 rounded-xl border border-slate-100 shadow-sm">
                        <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-blue-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-slate-700">Tangerang Pusat</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white px-4 py-3 rounded-xl border border-slate-100 shadow-sm">
                        <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-slate-700">Mesin Komputer</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white px-4 py-3 rounded-xl border border-slate-100 shadow-sm">
                        <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-slate-700">Harga Pabrik</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white px-4 py-3 rounded-xl border border-slate-100 shadow-sm">
                        <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-slate-700">Grosir & Retail</span>
                    </div>
                </div>
            </div>
            
            <!-- Image Grid -->
            <div class="lg:col-span-6 relative mt-10 lg:mt-0">
                <div class="grid grid-cols-2 gap-4 items-end">
                    <div class="space-y-4">
                        <div class="rounded-2xl overflow-hidden aspect-[3/4] reveal-up shadow-lg border border-slate-100">
                            <img src="{{ asset('images/dalam1.png') }}" width="300" height="400" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" alt="Gudang Kaos Kaki SDM Pusat Kaos Kaki">
                        </div>
                        <div class="bg-blue-brand p-5 rounded-2xl text-white reveal-up shadow-md">
                            <span class="text-2xl font-extrabold block mb-0.5 font-display">100%</span>
                            <span class="text-[9px] font-bold uppercase tracking-widest opacity-80">Produk Asli Pabrik</span>
                        </div>
                    </div>
                    <div class="rounded-2xl overflow-hidden aspect-[4/5] reveal-up shadow-lg border border-slate-100" style="transition-delay: 0.1s">
                        <img src="{{ asset('images/dalam2.png') }}" width="300" height="375" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" alt="Koleksi Kaos Kaki SDM Pusat Kaos Kaki">
                    </div>
                </div>
                <!-- Floating Badge -->
                <div class="absolute -top-4 -right-4 w-20 h-20 bg-white rounded-full flex items-center justify-center text-blue-brand text-[9px] font-black uppercase tracking-wider shadow-lg border border-slate-100 hidden md:flex animate-float leading-tight text-center z-10">
                    Kualitas<br>Terbaik
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16 md:py-24 bg-slate-50 border-t border-slate-100 relative overflow-hidden">
    <!-- Visual background blobs -->
    <div class="absolute bottom-0 left-10 w-80 h-80 bg-blue-500/5 rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-6 md:px-16">
        <div class="text-center max-w-3xl mx-auto mb-16 reveal-up">
            <span class="inline-block text-[10px] md:text-xs font-bold tracking-[0.25em] text-blue-brand uppercase bg-blue-50 px-3 py-1.5 rounded-full mb-3">Lokasi Kami</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800 tracking-tight font-display">
                Temukan Lokasi Toko Pusat <span class="text-blue-brand">SDM Pusat Kaos Kaki</span>
            </h2>
            <p class="text-slate-400 text-xs md:text-sm font-light mt-3 leading-relaxed">
                Kami siap menyuplai dan memproses kebutuhan kaos kaki Anda dengan cepat langsung dari Tangerang, Banten.
            </p>
        </div>

        <div class="grid lg:grid-cols-12 gap-8 items-stretch">
            <!-- Branch List Cards -->
            <div class="lg:col-span-4 space-y-4 max-h-[450px] overflow-y-auto pr-2 custom-scrollbar reveal-up">
                @foreach($cabangs as $index => $cabang)
                    <div 
                        class="bg-white p-5 rounded-2xl border border-slate-100 hover:border-blue-brand/30 hover:shadow-lg shadow-sm transition-all duration-300 cursor-pointer group"
                        onclick="focusBranch({{ $index }}, {{ $cabang->latitude }}, {{ $cabang->longitude }})"
                    >
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 group-hover:bg-blue-brand group-hover:text-white flex items-center justify-center text-blue-brand shrink-0 transition-colors duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-base font-bold text-slate-800 group-hover:text-blue-brand transition-colors duration-300">{{ $cabang->number }}</h3>
                                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed font-light">{{ $cabang->address ?? 'Alamat belum diatur' }}</p>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-600 mt-3 border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Aktif / Buka
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Map Wrapper -->
            <div class="lg:col-span-8 relative reveal-up" style="transition-delay: 0.1s">
                <div class="bg-white p-3 rounded-3xl border border-slate-100 shadow-md h-full min-h-[450px] relative overflow-hidden">
                    <div id="frontend-map" class="w-full h-full min-h-[420px] rounded-2xl z-10" style="border: 1px solid rgba(0,0,0,0.05);"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Include Leaflet CSS & JS globally for Frontend Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
    let map = null;
    let markers = [];

    document.addEventListener('DOMContentLoaded', function () {
        let cabangs = @json($cabangs);
        
        if (cabangs.length === 0) {
            document.getElementById('frontend-map').innerHTML = '<div class="flex items-center justify-center h-full text-slate-400 font-bold bg-slate-50 rounded-2xl">Lokasi cabang belum ditambahkan.</div>';
            return;
        }

        // Initialize Map centered around first branch
        map = L.map('frontend-map').setView([parseFloat(cabangs[0].latitude), parseFloat(cabangs[0].longitude)], 9);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(map);

        let bounds = [];

        cabangs.forEach((c, index) => {
            if (c.latitude && c.longitude) {
                let pinColor = '#1976D2'; // Blue brand pin
                
                let markerHtmlStyles = `
                  background-color: ${pinColor};
                  width: 1.5rem;
                  height: 1.5rem;
                  display: block;
                  left: -0.75rem;
                  top: -0.75rem;
                  position: relative;
                  border-radius: 2rem 2rem 0;
                  transform: rotate(45deg);
                  border: 2px solid #FFFFFF;
                  box-shadow: 0 4px 8px rgba(25, 118, 210, 0.4)
                `;

                let customIcon = L.divIcon({
                    className: 'custom-pin',
                    iconAnchor: [0, 24],
                    popupAnchor: [0, -36],
                    html: `<span style="${markerHtmlStyles}"></span>`
                });

                let marker = L.marker([parseFloat(c.latitude), parseFloat(c.longitude)], {icon: customIcon}).addTo(map);
                marker.bindPopup(`<div style="padding: 5px; font-family: inherit;">
                    <b style="font-size:13px;color:#1e293b;font-weight:700;">${c.number}</b>
                    <hr style="margin:5px 0; border:0; border-top:1px solid #f1f5f9;"/>
                    <p style="margin:0;font-size:11px;color:#64748b;line-height:1.4;font-weight:400;">${c.address || 'Alamat tidak tersedia'}</p>
                    <span style="display:inline-flex; align-items:center; gap:4px; font-size:9px; font-weight:700; color:#10b981; background:#f0fdf4; border:1px solid #bbf7d0; padding:2px 8px; border-radius:99px; margin-top:8px;">
                        <span style="width:4px; height:4px; border-radius:50%; background:#10b981;"></span>
                        Aktif / Buka
                    </span>
                </div>`);
                
                markers.push(marker);
                bounds.push([parseFloat(c.latitude), parseFloat(c.longitude)]);
            }
        });

        if (bounds.length > 1) {
            map.fitBounds(bounds, {padding: [60, 60]});
        } else if (bounds.length === 1) {
            map.setView(bounds[0], 12);
        }
    });

    window.focusBranch = function(index, lat, lng) {
        if (map && lat && lng) {
            map.setView([lat, lng], 14, {
                animate: true,
                duration: 1.5
            });
            setTimeout(() => {
                if (markers[index]) {
                    markers[index].openPopup();
                }
            }, 1000);
        }
    };
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 99px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
