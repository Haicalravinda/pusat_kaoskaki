<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SDM & NGR Pusat Kaos Kaki</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; margin: 0; }
        .font-display { font-family: 'Outfit', sans-serif; }

        /* Animated Mesh Gradient Background */
        .auth-canvas {
            position: fixed; inset: 0; z-index: 0;
            background: url('/images/login_register_bg.png') no-repeat center center;
            background-size: cover;
            overflow: hidden;
        }
        .auth-canvas::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, rgba(15, 23, 42, 0.3) 0%, rgba(2, 6, 17, 0.75) 100%);
            z-index: 1;
        }

        /* Floating Orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.4;
            animation: orbFloat 12s ease-in-out infinite alternate;
        }
        .orb-1 { width: 600px; height: 600px; background: radial-gradient(circle, #3b82f6, transparent 70%); top: -200px; right: -150px; }
        .orb-2 { width: 500px; height: 500px; background: radial-gradient(circle, #6366f1, transparent 70%); bottom: -150px; left: -100px; animation-delay: 4s; }
        .orb-3 { width: 350px; height: 350px; background: radial-gradient(circle, #06b6d4, transparent 70%); top: 40%; left: 20%; animation-delay: 8s; }
        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -20px) scale(1.08); }
            100% { transform: translate(-20px, 15px) scale(0.95); }
        }

        /* Grid pattern overlay */
        .grid-overlay {
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index: 1;
        }

        /* Glass Card */
        .glass-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(40px) saturate(180%);
            -webkit-backdrop-filter: blur(40px) saturate(180%);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 2rem;
            box-shadow: 0 40px 80px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.06);
        }

        /* Input styling */
        .auth-input {
            width: 100%;
            padding: 14px 18px;
            border-radius: 14px;
            background: rgba(255,255,255,0.04);
            border: 1.5px solid rgba(255,255,255,0.08);
            color: #fff;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }
        .auth-input::placeholder { color: rgba(255,255,255,0.25); }
        .auth-input:focus {
            border-color: #3b82f6;
            background: rgba(59,130,246,0.08);
            box-shadow: 0 0 0 4px rgba(59,130,246,0.1), 0 0 20px rgba(59,130,246,0.05);
        }
        .auth-input.has-error {
            border-color: #f43f5e;
            background: rgba(244,63,94,0.06);
        }

        /* Button */
        .btn-glow {
            position: relative;
            width: 100%;
            padding: 15px;
            border-radius: 14px;
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            border: none;
            background: linear-gradient(135deg, #2563eb, #3b82f6, #0ea5e9);
            background-size: 200% 200%;
            animation: gradientShift 4s ease infinite;
            color: #fff;
            transition: all 0.3s;
            overflow: hidden;
        }
        .btn-glow::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 16px;
            background: linear-gradient(135deg, #3b82f6, #06b6d4, #8b5cf6);
            z-index: -1;
            filter: blur(12px);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .btn-glow:hover::before { opacity: 0.6; }
        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(59,130,246,0.35);
        }
        .btn-glow:active { transform: translateY(0); }
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        /* Floating entrance */
        .float-in {
            animation: floatIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @keyframes floatIn {
            from { opacity: 0; transform: translateY(30px) scale(0.97); filter: blur(4px); }
            to { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
        }

        .label-auth {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: rgba(255,255,255,0.45);
            margin-bottom: 8px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <!-- Animated Canvas Background -->
    <div class="auth-canvas">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="grid-overlay"></div>
    </div>

    <div class="relative z-10 min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-[420px] float-in">
            {{-- Brand Logo --}}
            <div class="text-center mb-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3.5 group">
                    <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 p-2 flex items-center justify-center group-hover:scale-110 group-hover:border-blue-500/30 transition-all duration-300 shadow-lg shadow-black/20">
                        <img src="{{ asset('images/logo_sdm_ngr.png') }}" alt="SDM & NGR" width="56" height="56" loading="lazy" class="w-full h-full object-contain">
                    </div>
                    <div class="text-left">
                        <p class="font-black text-white text-xl leading-none font-display tracking-tight">SDM & NGR</p>
                        <p class="text-[10px] text-white/30 font-bold tracking-[0.2em] uppercase mt-1">Pusat Kaos Kaki</p>
                    </div>
                </a>
            </div>

            {{-- Login Card --}}
            <div class="glass-card p-8 md:p-10">
                <div class="mb-8">
                    <h1 class="text-2xl font-extrabold text-white mb-2 font-display tracking-tight">Masuk ke Akun</h1>
                    <p class="text-sm text-white/40 font-light">Silakan login untuk melanjutkan pemesanan</p>
                </div>

                {{-- Success Alert --}}
                @if (session('success'))
                    <div class="mb-6 flex items-start gap-3 bg-emerald-500/10 border border-emerald-500/20 p-4 rounded-2xl">
                        <div class="w-9 h-9 rounded-xl bg-emerald-500/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="pt-1">
                            <p class="text-sm font-bold text-emerald-400 leading-none mb-1">Berhasil!</p>
                            <p class="text-xs text-emerald-400/70 leading-relaxed">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                {{-- Error Alert --}}
                @if ($errors->has('email'))
                    <div class="mb-6 flex items-start gap-3 bg-rose-500/10 border border-rose-500/20 p-4 rounded-2xl">
                        <div class="w-9 h-9 rounded-xl bg-rose-500/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="pt-1">
                            <p class="text-sm font-bold text-rose-400 leading-none mb-1">Login Gagal</p>
                            <p class="text-xs text-rose-400/70 leading-relaxed">{{ $errors->first('email') }}</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('user.login') }}" x-data="{ showPass: false }" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div class="mb-5">
                        <label class="label-auth" for="email">Email</label>
                        <input
                            id="email" type="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            class="auth-input {{ $errors->has('email') ? 'has-error' : '' }}"
                            autocomplete="email" required>
                    </div>

                    {{-- Password --}}
                    <div class="mb-6">
                        <label class="label-auth" for="password">Password</label>
                        <div class="relative">
                            <input
                                id="password" :type="showPass ? 'text' : 'password'"
                                name="password" placeholder="••••••••"
                                class="auth-input pr-12"
                                autocomplete="current-password" required>
                            <button type="button" @click="showPass = !showPass"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-white/30 hover:text-white/70 transition-colors">
                                <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPass" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center justify-between mb-7">
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-white/15 bg-white/5 text-blue-500 focus:ring-blue-500/30 focus:ring-offset-0">
                            <span class="text-xs text-white/40 group-hover:text-white/60 transition-colors font-medium">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-glow">
                        Masuk Sekarang
                    </button>
                </form>

                {{-- Divider --}}
                <div class="flex items-center gap-4 my-7">
                    <div class="flex-1 h-px bg-white/8"></div>
                    <span class="text-[11px] text-white/25 font-medium">Belum punya akun?</span>
                    <div class="flex-1 h-px bg-white/8"></div>
                </div>

                <a href="{{ route('user.register') }}"
                   class="block w-full text-center py-3.5 rounded-xl border border-white/10 text-white/50 text-sm font-bold hover:bg-white/5 hover:text-white hover:border-white/20 transition-all duration-300">
                    Daftar Akun Baru
                </a>
            </div>

            <p class="text-center mt-8 text-[11px] text-white/20 font-medium">
                &copy; {{ date('Y') }} SDM & NGR Pusat Kaos Kaki. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
