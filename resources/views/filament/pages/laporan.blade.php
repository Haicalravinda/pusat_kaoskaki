<x-filament-panels::page>
    <div class="space-y-6" style="padding-bottom: 2rem;">
        
        <!-- Stunning Hero Banner (Bulletproof Inline Styles) -->
        <div style="position: relative; overflow: hidden; background: linear-gradient(135deg, #0A1128 0%, #1E3A5F 100%); border-radius: 1.5rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); border: 1px solid rgba(255, 255, 255, 0.1);">
            <div style="position: relative; z-index: 10; padding: 2.5rem 3.5rem;">
                <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.375rem 0.875rem; border-radius: 9999px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); margin-bottom: 1.5rem; backdrop-filter: blur(8px);">
                    <svg style="width: 1rem; height: 1rem; color: #FCD34D;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path></svg>
                    <span style="font-size: 0.65rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.2em; color: #D1FAE5;">Laporan Eksklusif</span>
                </div>
                
                <h2 style="font-size: 2.5rem; font-weight: 900; margin-bottom: 1rem; letter-spacing: -0.025em; color: #ffffff; line-height: 1.2;">
                    Pusat Analitik <span style="color: #34D399;">SDM & NGR</span>
                </h2>
                <p style="color: rgba(255, 255, 255, 0.85); font-size: 1.125rem; font-weight: 400; line-height: 1.625; max-width: 45rem; margin: 0;">
                    Evaluasi performa penjualan, temukan tren pembelian, dan ambil keputusan strategis berbasis data untuk mendominasi pasar kaos kaki.
                </p>
            </div>
            <!-- Decorative icon -->
            <div style="position: absolute; top: -2rem; right: -2rem; opacity: 0.08; transform: rotate(15deg);">
                <svg style="width: 24rem; height: 24rem; color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
            </div>
        </div>

        <!-- Download & Filter Card -->
        <div style="background: rgba(255, 255, 255, 0.95); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 1.5rem; padding: 2rem; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05); backdrop-filter: blur(10px);">
            
            <!-- Header -->
            <div style="margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0 0 0.25rem 0;">Unduh Laporan Penjualan</h3>
                <p style="font-size: 0.875rem; color: #64748b; margin: 0;">Gunakan filter di bawah untuk menyesuaikan jangka waktu laporan penjualan Anda.</p>
            </div>

            <!-- Form -->
            <form action="" method="GET" style="display: flex; flex-direction: column; gap: 1.5rem;">
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem; align-items: flex-end;">
                    
                    <!-- Start Date -->
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label style="font-size: 0.8rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em;">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" 
                            style="width: 100%; border: 1px solid #cbd5e1; border-radius: 0.75rem; padding: 0.75rem 1rem; font-size: 0.95rem; font-family: inherit; background: #f8fafc; color: #1e293b; outline: none; transition: all 0.2s;"
                            onfocus="this.style.borderColor='#1976D2'; this.style.boxShadow='0 0 0 3px rgba(25, 118, 210, 0.15)';"
                            onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';">
                    </div>

                    <!-- End Date -->
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label style="font-size: 0.8rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em;">Tanggal Akhir</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" 
                            style="width: 100%; border: 1px solid #cbd5e1; border-radius: 0.75rem; padding: 0.75rem 1rem; font-size: 0.95rem; font-family: inherit; background: #f8fafc; color: #1e293b; outline: none; transition: all 0.2s;"
                            onfocus="this.style.borderColor='#1976D2'; this.style.boxShadow='0 0 0 3px rgba(25, 118, 210, 0.15)';"
                            onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';">
                    </div>

                    <!-- Filter Buttons -->
                    <div style="display: flex; gap: 0.75rem;">
                        <button type="submit" 
                            style="flex: 1; background: #1976D2; color: white; border: none; border-radius: 0.75rem; padding: 0.8rem 1.5rem; font-size: 0.9rem; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(25, 118, 210, 0.2);"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px -2px rgba(25, 118, 210, 0.3)';"
                            onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(25, 118, 210, 0.2)';">
                            Filter
                        </button>
                        
                        <a href="{{ request()->url() }}" 
                            style="display: inline-flex; align-items: center; justify-content: center; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 0.8rem 1.5rem; font-size: 0.9rem; font-weight: 700; text-decoration: none; transition: all 0.2s;"
                            onmouseover="this.style.background='#e2e8f0'; this.style.color='#1e293b';"
                            onmouseout="this.style.background='#f1f5f9'; this.style.color='#475569';">
                            Reset
                        </a>
                    </div>
                </div>

                <!-- Export Buttons Divider -->
                <div style="height: 1px; background: #e2e8f0; margin: 0.5rem 0;"></div>

                <!-- Export Actions -->
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    
                    <a href="{{ route('admin.export.excel', request()->all()) }}" 
                        style="display: inline-flex; align-items: center; gap: 0.5rem; background: #10B981; color: white; border-radius: 0.75rem; padding: 0.8rem 1.5rem; font-size: 0.9rem; font-weight: 700; text-decoration: none; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px -2px rgba(16, 185, 129, 0.3)';"
                        onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(16, 185, 129, 0.2)';">
                        <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Unduh Excel (.CSV)
                    </a>

                    <a href="{{ route('admin.export.pdf', request()->all()) }}" target="_blank"
                        style="display: inline-flex; align-items: center; gap: 0.5rem; background: #E53935; color: white; border-radius: 0.75rem; padding: 0.8rem 1.5rem; font-size: 0.9rem; font-weight: 700; text-decoration: none; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(229, 57, 53, 0.2);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px -2px rgba(229, 57, 53, 0.3)';"
                        onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(229, 57, 53, 0.2)';">
                        <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak / Unduh PDF
                    </a>
                </div>

            </form>
        </div>
        
    </div>
</x-filament-panels::page>
