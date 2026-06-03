<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center gap-2 mb-4">
            <x-heroicon-o-map class="w-6 h-6 text-blue-500" />
            <h2 class="text-xl font-bold">Peta Persebaran Cabang</h2>
        </div>
        
        <div 
            x-data="initCabangMap(@js($this->getCabangData()))"
            class="w-full"
        >
            <div x-ref="mapContainer" style="height: 400px; width: 100%; border-radius: 1rem; z-index: 10; overflow: hidden; border: 1px solid rgba(0,0,0,0.1);"></div>
        </div>
    </x-filament::section>

    <script>
        if (typeof window.initCabangMap === 'undefined') {
            window.initCabangMap = function(mapData) {
                return {
                    map: null,
                    mapData: mapData,
                    
                    init() {
                        if (typeof L === 'undefined') {
                            let link = document.createElement('link');
                            link.rel = 'stylesheet';
                            link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                            document.head.appendChild(link);

                            let script = document.createElement('script');
                            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                            script.onload = () => this.renderMap();
                            document.head.appendChild(script);
                        } else {
                            setTimeout(() => this.renderMap(), 100);
                        }
                    },
                    
                    renderMap() {
                        if (this.mapData.length === 0) {
                            this.$refs.mapContainer.innerHTML = '<div style="display:flex; justify-content:center; align-items:center; height:100%; background:#f1f5f9; color:#64748b; font-weight:bold;">Belum ada data koordinat cabang. Tambahkan latitude & longitude pada Cabang.</div>';
                            return;
                        }

                        if (this.map !== null) {
                            this.map.remove();
                        }

                        this.map = L.map(this.$refs.mapContainer).setView([this.mapData[0].latitude, this.mapData[0].longitude], 10);

                        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                            attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
                            subdomains: 'abcd',
                            maxZoom: 20
                        }).addTo(this.map);

                        let bounds = [];

                        this.mapData.forEach(cabang => {
                            if (cabang.latitude && cabang.longitude) {
                                let markerColor = cabang.status === 'available' ? '#10b981' : '#ef4444';
                                let statusText = cabang.status === 'available' ? 'Aktif / Buka' : 'Tutup Sementara';
                                
                                let markerHtmlStyles = `
                                  background-color: ${markerColor};
                                  width: 1.5rem;
                                  height: 1.5rem;
                                  display: block;
                                  left: -0.75rem;
                                  top: -0.75rem;
                                  position: relative;
                                  border-radius: 2rem 2rem 0;
                                  transform: rotate(45deg);
                                  border: 2px solid #FFFFFF;
                                  box-shadow: 0 4px 6px rgba(0,0,0,0.3)
                                `;

                                let customIcon = L.divIcon({
                                    className: 'custom-pin',
                                    iconAnchor: [0, 24],
                                    labelAnchor: [-6, 0],
                                    popupAnchor: [0, -36],
                                    html: `<span style="${markerHtmlStyles}"></span>`
                                });

                                let marker = L.marker([parseFloat(cabang.latitude), parseFloat(cabang.longitude)], {icon: customIcon}).addTo(this.map);
                                marker.bindPopup(`<div style="padding: 5px;"><b>${cabang.number}</b><hr style="margin:5px 0;"/><p style="margin:0;font-size:12px;">${cabang.address || 'Alamat tidak tersedia'}</p><p style="margin:5px 0 0 0;font-size:12px;">Status: <b style="color:${markerColor}">${statusText}</b></p></div>`);
                                bounds.push([parseFloat(cabang.latitude), parseFloat(cabang.longitude)]);
                            }
                        });

                        if (bounds.length > 1) {
                            this.map.fitBounds(bounds, {padding: [50, 50]});
                        } else if (bounds.length === 1) {
                            this.map.setView(bounds[0], 12);
                        }
                    }
                }
            };
        }
    </script>
</x-filament-widgets::widget>
