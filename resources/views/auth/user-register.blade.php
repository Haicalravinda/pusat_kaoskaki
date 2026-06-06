<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | SDM Pusat Kaos Kaki</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; margin: 0; }
        .font-display { font-family: 'Outfit', sans-serif; }

        /* Beautiful Full-screen Background using AI generated image */
        .auth-canvas {
            position: fixed; 
            inset: 0; 
            z-index: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.45) 0%, rgba(15, 23, 42, 0.75) 100%), url('/customer_login_bg.png') no-repeat center center;
            background-size: cover;
            overflow: hidden;
        }

        /* Ambient glow blobs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.35;
            animation: orbFloat 14s ease-in-out infinite alternate;
        }
        .orb-1 { width: 550px; height: 550px; background: radial-gradient(circle, #3b82f6, transparent 70%); top: -150px; right: -100px; }
        .orb-2 { width: 450px; height: 450px; background: radial-gradient(circle, #f59e0b, transparent 70%); bottom: -100px; left: -80px; animation-delay: 5s; }
        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(25px, -15px) scale(1.05); }
            100% { transform: translate(-15px, 10px) scale(0.98); }
        }

        .grid-overlay {
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.015) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.015) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 1;
        }

        /* High-End White-Glass Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(25px) saturate(190%);
            -webkit-backdrop-filter: blur(25px) saturate(190%);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 2rem;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.5);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover {
            box-shadow: 0 35px 80px rgba(59, 130, 246, 0.15), 0 30px 70px rgba(0, 0, 0, 0.35);
            border-color: rgba(59, 130, 246, 0.3);
        }

        /* Input styling with extreme readability */
        .auth-input {
            width: 100%;
            padding: 12px 16px;
            border-radius: 0.75rem;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            outline: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .auth-input::placeholder { color: #94a3b8; }
        .auth-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }
        .auth-input.has-error {
            border-color: #f43f5e;
            background: #fff5f5;
        }

        /* Beautiful glowing primary button */
        .btn-glow {
            width: 100%;
            padding: 13px;
            border-radius: 0.75rem;
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            cursor: pointer;
            border: none;
            background: linear-gradient(135deg, #1e40af, #2563eb, #3b82f6);
            color: #fff;
            transition: all 0.25s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.25);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .btn-glow:hover {
            background: linear-gradient(135deg, #2563eb, #3b82f6, #60a5fa);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.35);
        }
        .btn-glow:active { transform: translateY(0); }

        .float-in {
            animation: floatIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @keyframes floatIn {
            from { opacity: 0; transform: translateY(20px); filter: blur(4px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }

        .label-auth {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .error-msg {
            font-size: 11px;
            color: #e11d48;
            margin-top: 4px;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-slate-950">
    <!-- Animated Canvas Background -->
    <div class="auth-canvas">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="grid-overlay"></div>
    </div>

    <div class="relative z-10 min-h-screen flex items-center justify-center p-4 py-10">
        <div class="w-full max-w-[430px] float-in">
            {{-- Brand Logo --}}
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3.5 group">
                    <div class="w-12 h-12 rounded-2xl bg-white/80 border border-slate-200 p-2 flex items-center justify-center group-hover:scale-105 transition-all duration-300 shadow-md">
                        <img src="{{ asset('images/logo_sdm.png') }}" alt="SDM Pusat Kaos Kaki" width="56" height="56" loading="lazy" class="w-full h-full object-contain">
                    </div>
                    <div class="text-left">
                        <p class="font-black text-slate-800 text-lg leading-none font-display tracking-tight">SDM Pusat Kaos Kaki</p>
                        <p class="text-[9px] text-white/50 font-extrabold tracking-[0.18em] uppercase mt-1">Socks Web Store</p>
                    </div>
                </a>
            </div>

            {{-- Register Card --}}
            <div class="glass-card p-8 md:p-10">
                <div class="mb-6">
                    <h1 class="text-2xl font-black text-slate-800 font-display tracking-tight">Buat Akun Baru</h1>
                    <p class="text-xs text-slate-500 font-medium mt-1">Daftar sekarang untuk mulai berbelanja kaos kaki dengan mudah</p>
                </div>

                {{-- Validation Errors Summary --}}
                @if ($errors->any())
                    <div class="mb-5 flex items-start gap-3 bg-rose-50 border border-rose-200 p-4 rounded-xl">
                        <div class="w-8 h-8 rounded-lg bg-rose-500/10 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="pt-0.5">
                            <p class="text-xs font-bold text-rose-800 leading-none mb-1">Pendaftaran Gagal</p>
                            <p class="text-[11px] text-rose-700/80 leading-relaxed">Silakan lengkapi dan perbaiki data form Anda.</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('user.register') }}" x-data="{ showPass: false, showConf: false }" novalidate>
                    @csrf

                    {{-- Name --}}
                    <div class="mb-4">
                        <label class="label-auth" for="name">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            class="auth-input {{ $errors->has('name') ? 'has-error' : '' }}" required>
                        @error('name') <p class="error-msg">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label class="label-auth" for="email">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            class="auth-input {{ $errors->has('email') ? 'has-error' : '' }}" required>
                        @error('email') <p class="error-msg">{{ $message }}</p> @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="mb-4">
                        <label class="label-auth" for="phone">Nomor Telepon / HP <span class="text-slate-400 font-normal normal-case tracking-normal">(opsional)</span></label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx"
                            class="auth-input {{ $errors->has('phone') ? 'has-error' : '' }}">
                        @error('phone') <p class="error-msg">{{ $message }}</p> @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-4">
                        <label class="label-auth" for="password">Password</label>
                        <div class="relative">
                            <input id="password" :type="showPass ? 'text' : 'password'" name="password"
                                placeholder="Minimal 6 karakter"
                                class="auth-input pr-12 {{ $errors->has('password') ? 'has-error' : '' }}" required>
                            <button type="button" @click="showPass = !showPass"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                                <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPass" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        @error('password') <p class="error-msg">{{ $message }}</p> @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-6">
                        <label class="label-auth" for="password_confirmation">Konfirmasi Password</label>
                        <div class="relative">
                            <input id="password_confirmation" :type="showConf ? 'text' : 'password'"
                                name="password_confirmation" placeholder="Ulangi password Anda"
                                class="auth-input pr-12" required>
                            <button type="button" @click="showConf = !showConf"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                                <svg x-show="!showConf" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showConf" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-glow">
                        Buat Akun Sekarang
                    </button>
                </form>

                {{-- Divider --}}
                <div class="flex items-center gap-4 my-6">
                    <div class="flex-1 h-px bg-slate-200"></div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Sudah punya akun?</span>
                    <div class="flex-1 h-px bg-slate-200"></div>
                </div>

                <a href="{{ route('user.login') }}"
                   class="block w-full text-center py-3 rounded-xl border border-slate-200 text-slate-500 text-xs font-black uppercase tracking-wider hover:bg-slate-50 hover:text-slate-800 hover:border-slate-300 transition-all duration-200">
                    Masuk ke Akun
                </a>
            </div>

            <p class="text-center mt-8 text-[11px] text-white/30 font-medium">
                &copy; {{ date('Y') }} SDM Pusat Kaos Kaki. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
