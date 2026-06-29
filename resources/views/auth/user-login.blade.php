<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SDM Pusat Kaos Kaki</title>
    <meta name="description" content="Masuk ke akun SDM Pusat Kaos Kaki">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak]{display:none!important}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;min-height:100vh;overflow-x:hidden}
        .font-display{font-family:'Outfit',sans-serif}

        /* === SPLIT LAYOUT === */
        .login-wrapper{display:flex;min-height:100vh}

        /* Left: Visual Panel */
        .visual-panel{
            display:none;position:relative;width:45%;overflow:hidden;
            background:linear-gradient(160deg,#0a1628 0%,#132744 40%,#1a3a5c 100%);
        }
        @media(min-width:1024px){.visual-panel{display:flex;align-items:center;justify-content:center}}
        .visual-panel::before{
            content:'';position:absolute;inset:0;
            background:url('/customer_login_bg.png') center/cover no-repeat;
            opacity:.15;mix-blend-mode:luminosity;
        }
        .vp-orb{position:absolute;border-radius:50%;filter:blur(100px);animation:orbDrift 18s ease-in-out infinite alternate}
        .vp-orb-1{width:400px;height:400px;background:#3b82f6;opacity:.12;top:-10%;right:-5%}
        .vp-orb-2{width:300px;height:300px;background:#f59e0b;opacity:.1;bottom:5%;left:-5%;animation-delay:6s}
        @keyframes orbDrift{0%{transform:translate(0,0) scale(1)}100%{transform:translate(20px,-20px) scale(1.08)}}

        .vp-content{position:relative;z-index:2;padding:3rem;max-width:420px}
        .vp-badge{
            display:inline-flex;align-items:center;gap:6px;
            background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);
            padding:6px 14px;border-radius:99px;font-size:10px;font-weight:700;
            color:rgba(255,255,255,.7);letter-spacing:.12em;text-transform:uppercase;margin-bottom:1.5rem;
        }
        .vp-badge span{width:6px;height:6px;border-radius:50%;background:#3b82f6;animation:pulse 2s infinite}
        @keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}
        .vp-title{font-family:'Outfit',sans-serif;font-size:2.5rem;font-weight:900;color:#fff;line-height:1.1;letter-spacing:-.03em;margin-bottom:.75rem}
        .vp-title em{font-style:normal;background:linear-gradient(135deg,#60a5fa,#38bdf8);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .vp-desc{font-size:.875rem;color:rgba(255,255,255,.5);line-height:1.7;margin-bottom:2rem}
        .vp-stats{display:flex;gap:1.5rem}
        .vp-stat-num{font-family:'Outfit',sans-serif;font-size:1.75rem;font-weight:900;color:#fff}
        .vp-stat-label{font-size:.65rem;color:rgba(255,255,255,.4);font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-top:2px}
        .vp-logo-bottom{position:absolute;bottom:2rem;left:3rem;display:flex;align-items:center;gap:10px;z-index:2}
        .vp-logo-bottom img{width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.1);padding:4px}
        .vp-logo-bottom span{color:rgba(255,255,255,.35);font-size:11px;font-weight:700;letter-spacing:.06em}

        /* Right: Form Panel */
        .form-panel{
            flex:1;display:flex;align-items:center;justify-content:center;padding:2rem;
            background:linear-gradient(180deg,#f8fafc 0%,#f1f5f9 100%);position:relative;
        }
        .form-panel::before{
            content:'';position:absolute;top:0;right:0;width:350px;height:350px;
            background:radial-gradient(circle,rgba(59,130,246,.06),transparent 70%);
            border-radius:50%;pointer-events:none;
        }
        .form-container{width:100%;max-width:420px;animation:fadeUp .7s cubic-bezier(.16,1,.3,1) both}
        @keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}

        /* Mobile brand header */
        .mobile-brand{display:flex;align-items:center;gap:10px;margin-bottom:2rem}
        @media(min-width:1024px){.mobile-brand{display:none}}
        .mobile-brand img{width:36px;height:36px;border-radius:10px;background:#fff;padding:4px;box-shadow:0 2px 8px rgba(0,0,0,.06)}
        .mobile-brand p{font-family:'Outfit',sans-serif;font-weight:800;font-size:1rem;color:#1e293b;letter-spacing:-.01em}

        .form-heading{font-family:'Outfit',sans-serif;font-size:1.65rem;font-weight:900;color:#0f172a;letter-spacing:-.03em;margin-bottom:4px}
        .form-sub{font-size:.8rem;color:#94a3b8;font-weight:500;margin-bottom:1.75rem}

        /* === ROLE CARDS === */
        .role-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:1.5rem}
        .role-card{
            position:relative;padding:14px 10px 12px;border-radius:14px;cursor:pointer;
            border:2px solid #e2e8f0;background:#fff;text-align:center;
            transition:all .3s cubic-bezier(.4,0,.2,1);
        }
        .role-card:hover{border-color:#cbd5e1;transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.06)}
        .role-card .rc-icon{font-size:24px;display:block;margin-bottom:6px;transition:transform .3s ease}
        .role-card:hover .rc-icon{transform:scale(1.12)}
        .role-card .rc-label{font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;transition:color .2s}
        .role-card .rc-check{
            position:absolute;top:6px;right:6px;width:18px;height:18px;border-radius:50%;
            display:flex;align-items:center;justify-content:center;
            opacity:0;transform:scale(.5);transition:all .3s cubic-bezier(.34,1.56,.64,1);
        }
        .role-card .rc-check svg{width:10px;height:10px;stroke:#fff;stroke-width:3;fill:none}

        /* Active states */
        .role-card.active-pelanggan{border-color:#3b82f6;background:linear-gradient(180deg,#eff6ff,#fff);box-shadow:0 8px 24px rgba(59,130,246,.1)}
        .role-card.active-pelanggan .rc-label{color:#1d4ed8}
        .role-card.active-pelanggan .rc-check{opacity:1;transform:scale(1);background:#3b82f6}

        .role-card.active-admin{border-color:#10b981;background:linear-gradient(180deg,#ecfdf5,#fff);box-shadow:0 8px 24px rgba(16,185,129,.1)}
        .role-card.active-admin .rc-label{color:#047857}
        .role-card.active-admin .rc-check{opacity:1;transform:scale(1);background:#10b981}

        .role-card.active-owner{border-color:#f59e0b;background:linear-gradient(180deg,#fffbeb,#fff);box-shadow:0 8px 24px rgba(245,158,11,.1)}
        .role-card.active-owner .rc-label{color:#b45309}
        .role-card.active-owner .rc-check{opacity:1;transform:scale(1);background:#f59e0b}

        /* === FORM FIELDS === */
        .field-group{margin-bottom:1rem}
        .field-label{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px}
        .field-label svg{width:14px;height:14px;color:#94a3b8}
        .field-input{
            width:100%;padding:11px 14px;border-radius:12px;font-size:14px;font-weight:500;
            border:1.5px solid #e2e8f0;background:#fff;color:#0f172a;outline:none;
            transition:all .2s ease;box-shadow:0 1px 3px rgba(0,0,0,.02);
        }
        .field-input::placeholder{color:#c1c9d6}
        .field-input:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.1)}
        .field-input.focus-green:focus{border-color:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.1)}
        .field-input.focus-amber:focus{border-color:#f59e0b;box-shadow:0 0 0 3px rgba(245,158,11,.1)}
        .field-input.has-error{border-color:#f43f5e;background:#fef2f2}

        /* === SUBMIT BUTTON === */
        .btn-submit{
            width:100%;padding:13px;border-radius:12px;border:none;cursor:pointer;
            font-size:13px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;
            color:#fff;display:flex;align-items:center;justify-content:center;gap:8px;
            transition:all .25s cubic-bezier(.4,0,.2,1);position:relative;overflow:hidden;
        }
        .btn-submit::after{
            content:'';position:absolute;inset:0;
            background:linear-gradient(90deg,transparent,rgba(255,255,255,.15),transparent);
            transform:translateX(-100%);transition:transform .6s ease;
        }
        .btn-submit:hover::after{transform:translateX(100%)}
        .btn-submit:hover{transform:translateY(-1px)}
        .btn-submit:active{transform:translateY(0)}
        .btn-submit svg{width:16px;height:16px}

        .btn-blue{background:linear-gradient(135deg,#1e40af,#3b82f6);box-shadow:0 4px 16px rgba(59,130,246,.3)}
        .btn-blue:hover{box-shadow:0 6px 24px rgba(59,130,246,.4)}
        .btn-green{background:linear-gradient(135deg,#047857,#10b981);box-shadow:0 4px 16px rgba(16,185,129,.3)}
        .btn-green:hover{box-shadow:0 6px 24px rgba(16,185,129,.4)}
        .btn-amber{background:linear-gradient(135deg,#b45309,#f59e0b);box-shadow:0 4px 16px rgba(245,158,11,.3)}
        .btn-amber:hover{box-shadow:0 6px 24px rgba(245,158,11,.4)}

        /* === ALERTS === */
        .alert-box{display:flex;align-items:start;gap:10px;padding:12px 14px;border-radius:12px;margin-bottom:1rem;animation:fadeUp .4s ease}
        .alert-box .alert-icon{width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .alert-box .alert-icon svg{width:14px;height:14px}
        .alert-success{background:#ecfdf5;border:1px solid #a7f3d0}
        .alert-success .alert-icon{background:rgba(16,185,129,.1)}
        .alert-success .alert-icon svg{color:#059669}
        .alert-success .at{font-size:11px;font-weight:700;color:#065f46}
        .alert-success .ad{font-size:11px;color:#047857;opacity:.8;margin-top:2px}
        .alert-error{background:#fef2f2;border:1px solid #fecaca}
        .alert-error .alert-icon{background:rgba(239,68,68,.1)}
        .alert-error .alert-icon svg{color:#ef4444}
        .alert-error .at{font-size:11px;font-weight:700;color:#991b1b}
        .alert-error .ad{font-size:11px;color:#b91c1c;opacity:.8;margin-top:2px}

        /* === EXTRAS === */
        .remember-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem}
        .remember-row label{display:flex;align-items:center;gap:6px;cursor:pointer;font-size:12px;color:#64748b;font-weight:500}
        .remember-row input[type=checkbox]{width:14px;height:14px;border-radius:4px;accent-color:#3b82f6}
        .divider-row{display:flex;align-items:center;gap:12px;margin:1.5rem 0 1rem}
        .divider-row .dl{flex:1;height:1px;background:#e2e8f0}
        .divider-row span{font-size:10px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.08em;white-space:nowrap}
        .btn-register{
            display:block;width:100%;text-align:center;padding:11px;border-radius:12px;
            border:1.5px solid #e2e8f0;color:#64748b;font-size:12px;font-weight:700;
            text-decoration:none;text-transform:uppercase;letter-spacing:.04em;
            transition:all .2s ease;background:#fff;
        }
        .btn-register:hover{border-color:#cbd5e1;background:#f8fafc;color:#334155;transform:translateY(-1px);box-shadow:0 4px 12px rgba(0,0,0,.04)}
        .footer-text{text-align:center;margin-top:2rem;font-size:11px;color:#cbd5e1;font-weight:500}
        @media(min-width:1024px){.footer-text{color:#94a3b8}}
    </style>
</head>
<body>
    <div class="login-wrapper" x-data="loginPage()" x-cloak>
        <!-- ═══ LEFT: Visual Panel ═══ -->
        <div class="visual-panel">
            <div class="vp-orb vp-orb-1"></div>
            <div class="vp-orb vp-orb-2"></div>
            <div class="vp-content">
                <div class="vp-badge"><span></span> SDM Pusat Kaos Kaki</div>
                <h1 class="vp-title">Selamat Datang di <em>Portal Login</em></h1>
                <p class="vp-desc">Satu pintu akses untuk seluruh tim — mulai dari pelanggan setia, admin staff, hingga pemilik usaha. Pilih peran Anda dan mulai bekerja.</p>
                <div class="vp-stats">
                    <div><div class="vp-stat-num">3</div><div class="vp-stat-label">Portal Akses</div></div>
                    <div><div class="vp-stat-num">24/7</div><div class="vp-stat-label">Tersedia</div></div>
                    <div><div class="vp-stat-num">100%</div><div class="vp-stat-label">Aman</div></div>
                </div>
            </div>
            <div class="vp-logo-bottom">
                <img src="{{ asset('images/logo_sdm.png') }}" alt="Logo">
                <span>© {{ date('Y') }} SDM Pusat Kaos Kaki</span>
            </div>
        </div>

        <!-- ═══ RIGHT: Form Panel ═══ -->
        <div class="form-panel">
            <div class="form-container">
                <!-- Mobile brand -->
                <div class="mobile-brand">
                    <img src="{{ asset('images/logo_sdm.png') }}" alt="SDM">
                    <p>SDM Pusat Kaos Kaki</p>
                </div>

                <h1 class="form-heading">Masuk ke Akun Anda</h1>
                <p class="form-sub">Pilih peran, lalu masukkan email dan password Anda.</p>

                <!-- Role Cards -->
                <div class="role-cards">
                    <div class="role-card" :class="activeRole==='pelanggan'?'active-pelanggan':''" @click="setRole('pelanggan')">
                        <div class="rc-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
                        <span class="rc-icon">🛒</span>
                        <span class="rc-label">Pelanggan</span>
                    </div>
                    <div class="role-card" :class="activeRole==='admin'?'active-admin':''" @click="setRole('admin')">
                        <div class="rc-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
                        <span class="rc-icon">⚙️</span>
                        <span class="rc-label">Admin Staff</span>
                    </div>
                    <div class="role-card" :class="activeRole==='owner'?'active-owner':''" @click="setRole('owner')">
                        <div class="rc-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
                        <span class="rc-icon">👑</span>
                        <span class="rc-label">Owner Bos</span>
                    </div>
                </div>

                <!-- Alerts -->
                @if(session('success'))
                <div class="alert-box alert-success">
                    <div class="alert-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                    <div><div class="at">Berhasil!</div><div class="ad">{{ session('success') }}</div></div>
                </div>
                @endif
                @if($errors->has('email'))
                <div class="alert-box alert-error">
                    <div class="alert-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                    <div><div class="at">Masuk Gagal</div><div class="ad">{{ $errors->first('email') }}</div></div>
                </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ url('/login') }}" x-data="{showPass:false}" novalidate>
                    @csrf
                    <input type="hidden" name="role" :value="activeRole">

                    <div class="field-group">
                        <label class="field-label" for="email">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Alamat Email
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                               class="field-input" :class="{'has-error':'{{ $errors->has('email')?'1':'' }}','focus-green':activeRole==='admin','focus-amber':activeRole==='owner'}"
                               autocomplete="email" required>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="password">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Password
                        </label>
                        <div style="position:relative">
                            <input id="password" :type="showPass?'text':'password'" name="password" placeholder="Masukkan password"
                                   class="field-input" style="padding-right:44px"
                                   :class="{'focus-green':activeRole==='admin','focus-amber':activeRole==='owner'}"
                                   autocomplete="current-password" required>
                            <button type="button" @click="showPass=!showPass" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;padding:4px;transition:color .2s" onmouseover="this.style.color='#475569'" onmouseout="this.style.color='#94a3b8'">
                                <svg x-show="!showPass" style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPass" x-cloak style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="remember-row">
                        <label><input type="checkbox" name="remember"> Ingat saya</label>
                    </div>

                    <button type="submit" class="btn-submit" :class="{'btn-blue':activeRole==='pelanggan','btn-green':activeRole==='admin','btn-amber':activeRole==='owner'}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span x-text="activeRole==='pelanggan'?'Masuk sebagai Pelanggan':(activeRole==='admin'?'Masuk sebagai Admin Staff':'Masuk sebagai Owner Bos')"></span>
                    </button>
                </form>

                <!-- Register (pelanggan only) -->
                <div x-show="activeRole==='pelanggan'" x-transition.opacity.duration.300ms>
                    <div class="divider-row"><div class="dl"></div><span>Belum punya akun?</span><div class="dl"></div></div>
                    <a href="{{ route('user.register') }}" class="btn-register">Daftar Akun Baru</a>
                </div>

                <p class="footer-text">&copy; {{ date('Y') }} SDM Pusat Kaos Kaki. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script>
    function loginPage(){
        return{
            activeRole:'{{ old("role","pelanggan") }}',
            setRole(r){this.activeRole=r}
        }
    }
    </script>
</body>
</html>
