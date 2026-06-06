<x-filament-widgets::widget>
    @php
        $data = $this->getData();
    @endphp

    <div class="owner-dark-banner"
        style="position:relative; overflow:hidden; border-radius:1.75rem; background:linear-gradient(135deg, #1A1816 0%, #292421 50%, #1A1816 100%); border:1px solid rgba(245,158,11,0.2); box-shadow:0 25px 60px rgba(28,25,23,0.5);">
        {{-- Animated Ambient Background Light --}}
        <div style="position:absolute; inset:0; z-index:0;">
            <div
                style="position:absolute; top:-40%; left:-10%; width:70%; height:220%; background:linear-gradient(to right, rgba(245,158,11,0.18), transparent); filter:blur(80px); border-radius:50%; transform:rotate(15deg);">
            </div>
            <div
                style="position:absolute; bottom:-40%; right:-10%; width:60%; height:200%; background:linear-gradient(to left, rgba(251,191,36,0.12), transparent); filter:blur(80px); border-radius:50%; transform:rotate(-15deg);">
            </div>
        </div>
        {{-- Pattern --}}
        <div
            style="position:absolute; inset:0; z-index:0; opacity:0.03; background-image:url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNmZmYiLz48L3N2Zz4=');">
        </div>

        <div style="position:relative; z-index:10; padding:3rem 3.5rem;">
            {{-- Top row --}}
            <div
                style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:1.25rem; margin-bottom:2rem;">
                <div
                    style="display:inline-flex; align-items:center; gap:0.6rem; padding:0.5rem 1.25rem; border-radius:9999px; background:rgba(245,158,11,0.12); border:1px solid rgba(245,158,11,0.25);">
                    <span style="position:relative; display:inline-flex; width:0.55rem; height:0.55rem;">
                        <span
                            style="position:absolute; display:inline-flex; width:100%; height:100%; border-radius:9999px; background:#FBBF24; opacity:0.75; animation:ping 1.2s cubic-bezier(0,0,0.2,1) infinite;"></span>
                        <span
                            style="position:relative; display:inline-flex; border-radius:9999px; width:0.55rem; height:0.55rem; background:#F59E0B;"></span>
                    </span>
                    <span
                        style="font-size:0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:0.22em; color:rgba(253,230,138,0.95);">Owner
                        Dashboard • Executive View</span>
                </div>
                <span
                    id="realtime-owner-clock"
                    style="font-size:0.8rem; font-weight:800; color:#FBBF24; letter-spacing:0.02em;">
                    --:--:-- WIB
                </span>
            </div>

            {{-- Heading --}}
            <div style="margin-bottom:2.5rem;">
                <h1
                    style="font-size:2.5rem; font-weight:900; color:#ffffff; line-height:1.25; margin:0 0 0.75rem 0; letter-spacing:-0.03em;">
                    Selamat Datang, <span
                        style="color:#F59E0B; background: linear-gradient(to right, #F59E0B, #FBBF24); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Bos!</span>
                    👑
                </h1>
                <p
                    style="color:#D6D3D1; font-size:0.95rem; font-weight:300; line-height:1.7; max-width:750px; margin:0;">
                    Pantau seluruh performa bisnis SDM Pusat Kaos Kaki dari sini. Laporan keuangan, analisis penjualan,
                    dan manajemen karyawan dalam satu tampilan terpadu.
                </p>
            </div>

            {{-- Stats Grid --}}
            <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:1.25rem;">
                {{-- Total Pendapatan --}}
                <div
                    style="padding:1.5rem 1.75rem; background:linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.05)); border:1px solid rgba(245,158,11,0.2); border-radius:1.25rem; transition: all 0.3s ease;">
                    <p
                        style="font-size:0.65rem; color:rgba(253,230,138,0.75); text-transform:uppercase; letter-spacing:0.18em; font-weight:700; margin:0 0 0.4rem 0;">
                        Total Pendapatan</p>
                    <p style="font-size:1.55rem; font-weight:900; color:#ffffff; margin:0; letter-spacing:-0.01em;">Rp
                        {{ number_format($data['totalRevenue'], 0, ',', '.') }}
                    </p>
                    <p style="font-size:0.65rem; color:rgba(245,158,11,0.5); font-weight:600; margin:0.4rem 0 0 0;">
                        Semua transaksi lunas</p>
                </div>

                {{-- Bulan Ini --}}
                <div
                    style="padding:1.5rem 1.75rem; background:linear-gradient(135deg, rgba(52,211,153,0.15), rgba(52,211,153,0.05)); border:1px solid rgba(52,211,153,0.2); border-radius:1.25rem; transition: all 0.3s ease;">
                    <p
                        style="font-size:0.65rem; color:rgba(167,243,208,0.75); text-transform:uppercase; letter-spacing:0.18em; font-weight:700; margin:0 0 0.4rem 0;">
                        Bulan Ini</p>
                    <p style="font-size:1.55rem; font-weight:900; color:#ffffff; margin:0; letter-spacing:-0.01em;">Rp
                        {{ number_format($data['monthRevenue'], 0, ',', '.') }}
                    </p>
                    <p style="font-size:0.65rem; color:rgba(52,211,153,0.5); font-weight:600; margin:0.4rem 0 0 0;">
                        {{ now()->translatedFormat('F Y') }}
                    </p>
                </div>

                {{-- Total Pesanan --}}
                <div
                    style="padding:1.5rem 1.75rem; background:linear-gradient(135deg, rgba(56,189,248,0.15), rgba(56,189,248,0.05)); border:1px solid rgba(56,189,248,0.2); border-radius:1.25rem; transition: all 0.3s ease;">
                    <p
                        style="font-size:0.65rem; color:rgba(186,230,253,0.75); text-transform:uppercase; letter-spacing:0.18em; font-weight:700; margin:0 0 0.4rem 0;">
                        Total Pesanan</p>
                    <p style="font-size:1.55rem; font-weight:900; color:#ffffff; margin:0; letter-spacing:-0.01em;">
                        {{ number_format($data['totalOrders']) }}
                    </p>
                    <p style="font-size:0.65rem; color:rgba(56,189,248,0.5); font-weight:600; margin:0.4rem 0 0 0;">Hari
                        ini: Rp {{ number_format($data['todayRevenue'], 0, ',', '.') }}</p>
                </div>

                {{-- Aset Bisnis --}}
                <div
                    style="padding:1.5rem 1.75rem; background:linear-gradient(135deg, rgba(139,92,246,0.15), rgba(139,92,246,0.05)); border:1px solid rgba(139,92,246,0.2); border-radius:1.25rem; transition: all 0.3s ease;">
                    <p
                        style="font-size:0.65rem; color:rgba(221,214,254,0.75); text-transform:uppercase; letter-spacing:0.18em; font-weight:700; margin:0 0 0.4rem 0;">
                        Aset Bisnis</p>
                    <p style="font-size:1.55rem; font-weight:900; color:#ffffff; margin:0; letter-spacing:-0.01em;">
                        {{ $data['totalProducts'] }} <span
                            style="font-size:0.95rem; font-weight:700; color:rgba(196,181,253,0.85);">Produk</span>
                    </p>
                    <p style="font-size:0.65rem; color:rgba(139,92,246,0.5); font-weight:600; margin:0.4rem 0 0 0;">
                        {{ $data['totalStaff'] }} karyawan aktif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes ping {

            75%,
            100% {
                transform: scale(2.2);
                opacity: 0;
            }
        }

        @media (max-width: 1024px) {
            .owner-dark-banner div[style*="grid-template-columns:repeat(4"] {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }
    </style>

    <script>
        (function() {
            function updateOwnerClock() {
                const el = document.getElementById('realtime-owner-clock');
                if (!el) return;

                const now = new Date();
                const options = {
                    timeZone: 'Asia/Jakarta',
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                };

                try {
                    const formatter = new Intl.DateTimeFormat('id-ID', options);
                    let formatted = formatter.format(now).replace(/pukul\s/g, '').replace(/,/g, '');
                    el.textContent = formatted + ' WIB';
                } catch (e) {
                    console.error(e);
                }
            }

            updateOwnerClock();
            setInterval(updateOwnerClock, 1000);

            // Support Livewire navigation
            document.addEventListener('livewire:navigated', updateOwnerClock);
        })();
    </script>
</x-filament-widgets::widget>