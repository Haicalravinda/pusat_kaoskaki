<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SDM Pusat Kaos Kaki - Distributor & pusat grosir kaos kaki terlengkap. Harga pabrik, kualitas premium untuk reseller & retail.">
    <meta name="keywords" content="kaos kaki, pusat kaos kaki, grosir kaos kaki, distributor kaos kaki, SDM Pusat Kaos Kaki, kaos kaki murah, kaos kaki premium">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'SDM Pusat Kaos Kaki | Pusat Kaos Kaki Premium')">
    <meta property="og:description" content="SDM Pusat Kaos Kaki - Produsen & distributor grosir kaos kaki berkualitas premium langsung dari pabrik.">
    <meta property="og:image" content="{{ asset('images/logo_sdm.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'SDM Pusat Kaos Kaki | Pusat Kaos Kaki Premium')">
    <meta property="twitter:description" content="SDM Pusat Kaos Kaki - Produsen & distributor grosir kaos kaki berkualitas premium langsung dari pabrik.">
    <meta property="twitter:image" content="{{ asset('images/logo_sdm.png') }}">
    
    <title>@yield('title', 'SDM Pusat Kaos Kaki | Pusat Kaos Kaki')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')

    <style>
        [x-cloak] { display: none !important; }
        body { 
            font-family: 'Inter', sans-serif; 
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background-color: #F8FAFC;
        }
        .font-display {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>
<body class="bg-surface text-slate-800 overflow-x-hidden">
    <!-- Page Preloader -->
    <div id="preloader" class="fixed inset-0 z-[1000] gradient-hero flex flex-col items-center justify-center text-white" aria-hidden="true">
        <div class="relative overflow-hidden mb-8">
            <span class="text-3xl md:text-5xl font-black tracking-[-0.04em] uppercase block preloader-logo font-display">SDM Pusat Kaos Kaki</span>
        </div>
        <div class="flex flex-col items-center gap-3">
            <div class="w-28 h-[2px] bg-white/10 relative overflow-hidden rounded-full">
                <div class="absolute inset-0 bg-accent preloader-bar rounded-full"></div>
            </div>
            <span class="text-[8px] font-bold tracking-[0.5em] uppercase text-white/40">Pusat Kaos Kaki</span>
        </div>
    </div>
    <script>
        // Instantly hide preloader if already shown in this session (prevents flash on page navigation)
        if (sessionStorage.getItem('preloader_shown')) {
            document.getElementById('preloader').style.display = 'none';
        }
    </script>
    
    <div class="min-h-screen flex flex-col">
        @yield('content')
    </div>
    
    @livewireScripts
    
    <!-- Midtrans Snap JS for Payment Gateway Integration (Deferred for performance) -->
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}" defer></script>
    
    <!-- Chatbot Database Injection -->
    @php
        $chatbotProducts = \App\Models\Product::with('category')->get()->map(function($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'description' => $product->description,
                'category' => $product->category->name ?? 'Kaos Kaki',
                'image' => $product->image ? (Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image)) : null
            ];
        });
    @endphp
    <script>
        window.chatbotProducts = @js($chatbotProducts);
    </script>
    
    <!-- Include the Chatbot Floating Widget -->
    @include('partials.chatbot')

    @stack('scripts')
</body>
</html>
