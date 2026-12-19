<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Administrator - PMB STAINAA</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="{{ asset('assets_portal/bootstrap/css/bootstrap.min.css') }}">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('assets_portal/icons/bootstrap-icons.css') }}">

    <style>
        :root {
            /* STAINAA Official Palette (Preserved) */
            --stainaa-green: #0B6B3A;
            --stainaa-gold: #20A464;
            --stainaa-brown: #198754;
            --stainaa-dark: #212529;
            --stainaa-gray: #6C757D;
            --stainaa-light-gray: #f4f7f5;
            --stainaa-green-light: #e6f4ea;
            --stainaa-white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #edf5f0 0%, #f7faf8 50%, #eaf4ee 100%);
            color: var(--stainaa-dark);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
        }

        /* Outer Clean Floating White Card (XL Default >= 1200px) */
        .login-shell {
            width: 100%;
            max-width: 1020px;
            background-color: var(--stainaa-white);
            border-radius: 28px;
            padding: 2.25rem;
            box-shadow: 0 24px 64px rgba(11, 107, 58, 0.08), 0 6px 20px rgba(0, 0, 0, 0.035);
            display: grid;
            grid-template-columns: minmax(0, 0.94fr) minmax(0, 1.06fr);
            gap: 2.25rem;
            align-items: stretch;
            position: relative;
            overflow: hidden;
        }

        .login-visual-panel,
        .login-form-panel {
            min-width: 0;
            max-width: 100%;
        }

        /* Soft Ambient Corner Glow (Top Right & Bottom Left, STAINAA Green Palette) */
        .login-shell::before {
            content: '';
            position: absolute;
            top: -90px;
            right: -90px;
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(32, 164, 100, 0.24) 0%, rgba(11, 107, 58, 0.05) 45%, rgba(255, 255, 255, 0) 72%);
            pointer-events: none;
            z-index: 0;
        }

        .login-shell::after {
            content: '';
            position: absolute;
            bottom: -95px;
            left: -80px;
            width: 240px;
            height: 240px;
            background: radial-gradient(circle, rgba(11, 107, 58, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* =========================================================
           LEFT INSET HERO PANEL (Super-Rounded Card with Green-Veiled Photo)
           ========================================================= */
        .login-visual-panel {
            position: relative;
            z-index: 1;
            border-radius: 36px;
            padding: 3rem 2.5rem 2.25rem 2.5rem;
            background-color: var(--stainaa-green);
            background-image:
                linear-gradient(160deg, rgba(11, 107, 58, 0.84) 0%, rgba(25, 135, 84, 0.82) 52%, rgba(6, 75, 40, 0.92) 100%),
                url('{{ asset('assets_portal/images/paralax.jpeg') }}');
            background-size: cover;
            background-position: center;
            color: var(--stainaa-white);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 540px;
            overflow: hidden;
            box-shadow: 0 14px 32px rgba(11, 107, 58, 0.2);
        }

        .visual-headline {
            font-size: 2.05rem;
            font-weight: 800;
            line-height: 1.22;
            letter-spacing: -0.5px;
            color: var(--stainaa-white);
            margin: 0 0 1rem 0;
            max-width: 310px;
        }

        .visual-subtitle {
            font-size: 0.88rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.88);
            margin: 0;
            max-width: 300px;
            font-weight: 400;
        }

        /* Subtle Bottom Info Pill on Left Panel */
        .visual-bottom-meta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 18px;
            padding: 0.85rem 1rem;
            margin-top: 2rem;
        }

        .visual-bottom-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background-color: rgba(255, 255, 255, 0.95);
            color: var(--stainaa-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .visual-bottom-meta > div:last-child {
            min-width: 0;
        }

        .visual-bottom-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--stainaa-white);
            line-height: 1.25;
            word-break: break-word;
        }

        .visual-bottom-sub {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.82);
            margin: 2px 0 0 0;
            line-height: 1.35;
            word-break: break-word;
        }

        /* =========================================================
           RIGHT FORM PANEL (Centered Minimalist Style)
           ========================================================= */
        .login-form-panel {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 1.25rem 1.75rem;
        }

        /* Centered Top Brand Logo + Name */
        .brand-lockup {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            margin: 0 auto 1.25rem auto;
        }

        .brand-lockup img {
            height: 36px;
            width: auto;
            object-fit: contain;
        }

        .brand-lockup-text {
            font-size: 1.08rem;
            font-weight: 800;
            color: var(--stainaa-green);
            letter-spacing: -0.2px;
        }

        /* Centered Welcome Headings */
        .form-heading {
            text-align: center;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--stainaa-dark);
            letter-spacing: -0.4px;
            margin: 0 0 0.35rem 0;
        }

        .form-subheading {
            text-align: center;
            font-size: 0.86rem;
            color: var(--stainaa-gray);
            margin: 0 0 1.65rem 0;
        }

        /* Soft Filled Minimal Inputs */
        .input-group-minimal {
            position: relative;
            margin-bottom: 0.9rem;
        }

        .minimal-input {
            width: 100%;
            height: 50px;
            padding: 0 1.1rem;
            background-color: var(--stainaa-light-gray);
            border: 1.5px solid transparent;
            border-radius: 13px;
            font-size: 0.9rem;
            color: var(--stainaa-dark);
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .minimal-input::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        .minimal-input:focus {
            outline: none;
            background-color: var(--stainaa-white);
            border-color: var(--stainaa-green);
            box-shadow: 0 0 0 3.5px rgba(11, 107, 58, 0.12);
        }

        .minimal-input-password {
            padding-right: 3rem;
        }

        .btn-toggle-eye {
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #8c98a4;
            font-size: 1.08rem;
            cursor: pointer;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
        }

        .btn-toggle-eye:hover {
            color: var(--stainaa-green);
        }

        /* Captcha Row (Matching Soft Minimal Inputs) */
        .captcha-row {
            display: flex;
            align-items: stretch;
            gap: 0.6rem;
            margin-bottom: 0.7rem;
        }

        .captcha-input {
            flex: 1;
            min-width: 0;
            height: 50px;
            padding: 0 1rem;
            background-color: var(--stainaa-light-gray);
            border: 1.5px solid transparent;
            border-radius: 13px;
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--stainaa-dark);
            transition: all 0.2s ease;
        }

        .captcha-input::placeholder {
            letter-spacing: 0.4px;
            font-weight: 400;
            text-transform: none;
            color: #94a3b8;
            font-size: 0.86rem;
        }

        .captcha-input:focus {
            outline: none;
            background-color: var(--stainaa-white);
            border-color: var(--stainaa-green);
            box-shadow: 0 0 0 3.5px rgba(11, 107, 58, 0.12);
        }

        .captcha-box {
            height: 50px;
            border-radius: 13px;
            background-color: var(--stainaa-light-gray);
            border: 1.5px solid #e6ece8;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
            flex-shrink: 0;
            transition: border-color 0.2s ease;
        }

        .captcha-box:hover {
            border-color: var(--stainaa-green);
        }

        .captcha-box img {
            height: 44px;
            width: auto;
            display: block;
            user-select: none;
        }

        .btn-captcha-refresh {
            width: 50px;
            height: 50px;
            border-radius: 13px;
            background-color: var(--stainaa-light-gray);
            border: 1.5px solid transparent;
            color: var(--stainaa-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .btn-captcha-refresh:hover {
            background-color: var(--stainaa-green-light);
            color: var(--stainaa-green);
            border-color: rgba(11, 107, 58, 0.2);
            transform: rotate(90deg);
        }

        /* Meta Row: Remember & Forgot Password */
        .meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.35rem;
        }

        .remember-check {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.8rem;
            color: var(--stainaa-gray);
            cursor: pointer;
            user-select: none;
            margin: 0;
        }

        .remember-check input {
            accent-color: var(--stainaa-green);
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--stainaa-gray);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: var(--stainaa-green);
        }

        /* Primary Submit Button */
        .btn-login-primary {
            width: 100%;
            height: 50px;
            background-color: var(--stainaa-green);
            color: var(--stainaa-white);
            border: none;
            border-radius: 13px;
            font-size: 0.94rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.22s ease;
            box-shadow: 0 8px 20px rgba(11, 107, 58, 0.22);
        }

        .btn-login-primary:hover {
            background-color: var(--stainaa-gold);
            box-shadow: 0 10px 24px rgba(32, 164, 100, 0.28);
            transform: translateY(-1px);
        }

        .btn-login-primary:active {
            transform: translateY(0);
        }

        /* Subtle Divider ("atau akses lainnya") */
        .divider-text {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            margin: 1.35rem 0 1.05rem 0;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        .divider-text::before,
        .divider-text::after {
            content: '';
            flex: 1;
            height: 1px;
            background-color: #e8eeea;
        }

        /* Bottom 2-Column Quick Access Pill Buttons (Matching Reference Layout) */
        .alt-actions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .btn-alt-pill {
            height: 44px;
            border-radius: 12px;
            border: 1.5px solid #e5ece7;
            background-color: var(--stainaa-white);
            color: var(--stainaa-dark);
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: all 0.2s ease;
        }

        .btn-alt-pill i {
            color: var(--stainaa-green);
            font-size: 0.95rem;
        }

        .btn-alt-pill:hover {
            border-color: var(--stainaa-green);
            background-color: var(--stainaa-green-light);
            color: var(--stainaa-green);
        }

        /* =========================================================
           RESPONSIVE BREAKPOINTS: LG, MD, SM, & XS (Mobile-First Safe)
           ========================================================= */

        /* LG: 992px – 1199.98px (Laptop / Compact Desktop) */
        @media (max-width: 1199.98px) {
            .login-shell {
                max-width: 920px;
                padding: 1.75rem;
                gap: 1.75rem;
                grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
            }

            .login-visual-panel {
                padding: 2.5rem 2rem 2rem 2rem;
                min-height: 500px;
                border-radius: 30px;
            }

            .visual-headline {
                font-size: 1.82rem;
            }

            .login-form-panel {
                padding: 1rem 1.25rem;
            }
        }

        /* MD: 768px – 991.98px (Tablet — Tampilkan Card Form saja di tengah) */
        @media (max-width: 991.98px) {
            body {
                padding: 1.5rem 1.25rem;
                align-items: center;
            }

            .login-shell {
                grid-template-columns: minmax(0, 1fr);
                max-width: 440px;
                padding: 2rem 1.85rem;
                gap: 0;
                border-radius: 26px;
            }

            .login-visual-panel {
                display: none;
            }

            .login-form-panel {
                padding: 0;
            }
        }

        /* SM: 576px – 767.98px (Large Mobile / Small Tablet) */
        @media (max-width: 767.98px) {
            body {
                padding: 1.25rem 1rem;
                align-items: center;
            }

            .login-shell {
                max-width: 420px;
                padding: 1.75rem 1.5rem;
                border-radius: 24px;
            }

            .form-heading {
                font-size: 1.55rem;
            }
        }

        /* XS: < 576px (Mobile Phones 320px – 575px) */
        @media (max-width: 575.98px) {
            body {
                padding: 1rem 0.85rem;
                align-items: center;
            }

            .login-shell {
                max-width: 100%;
                padding: 1.5rem 1.2rem;
                border-radius: 22px;
            }

            .brand-lockup {
                margin-bottom: 0.9rem;
            }

            .brand-lockup img {
                height: 32px;
            }

            .brand-lockup-text {
                font-size: 1rem;
            }

            .form-heading {
                font-size: 1.45rem;
            }

            .form-subheading {
                font-size: 0.82rem;
                margin-bottom: 1.35rem;
            }

            .minimal-input,
            .btn-login-primary {
                height: 46px;
                font-size: 0.88rem;
                border-radius: 12px;
            }

            /* Captcha wraps cleanly onto 2 neat rows on small phones — zero overflow */
            .captcha-row {
                flex-wrap: wrap;
                gap: 0.55rem;
            }

            .captcha-input {
                flex: 1 1 100%;
                height: 46px;
                border-radius: 12px;
            }

            .captcha-box {
                flex: 1 1 auto;
                height: 46px;
                border-radius: 12px;
            }

            .captcha-box img {
                height: 40px;
                max-width: 100%;
            }

            .btn-captcha-refresh {
                width: 46px;
                height: 46px;
                border-radius: 12px;
            }

            .meta-row {
                margin-bottom: 1.15rem;
            }

            .alt-actions-grid {
                gap: 0.55rem;
            }

            .btn-alt-pill {
                height: 42px;
                font-size: 0.78rem;
                padding: 0 0.5rem;
            }
        }

        /* Ultra-small devices (< 360px) */
        @media (max-width: 359.98px) {
            .alt-actions-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="login-shell">
        <!-- LEFT PANEL: Super-Rounded Green-Veiled Campus Photo Card -->
        <div class="login-visual-panel">
            <div>
                <h1 class="visual-headline">Kelola PMB lebih mudah dengan dashboard</h1>
                <p class="visual-subtitle">
                    Kelola data pendaftar, ujian seleksi, validasi pembayaran, hingga penetapan NIM mahasiswa baru STAINAA dalam satu panel terpusat.
                </p>
            </div>

            <div class="visual-bottom-meta">
                <div class="visual-bottom-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <div class="visual-bottom-title">Admin Console &bull; T.A. {{ date('Y') }}/{{ date('Y') + 1 }}</div>
                    <p class="visual-bottom-sub">STAI Nurul Abror Al-Robbaniyin Banyuwangi</p>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL: Centered Clean Minimal Login Form -->
        <div class="login-form-panel">
            <!-- Top Centered Logo & Brand -->
            <div class="brand-lockup">
                <img src="{{ asset('assets_portal/images/stainaa.png') }}" alt="Logo STAINAA">
                <span class="brand-lockup-text">PMB STAINAA</span>
            </div>

            <!-- Centered Greeting -->
            <h2 class="form-heading">Selamat Datang</h2>
            <p class="form-subheading">Silakan masuk ke akun administrator Anda</p>

            <!-- Flash & Validation Alerts -->
            @if(session('error'))
                <div class="alert alert-danger border-0 rounded-3 py-2 px-3 small d-flex align-items-center gap-2 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0 text-danger"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 py-2 px-3 small d-flex align-items-center gap-2 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill flex-shrink-0 text-success"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0 rounded-3 py-2 px-3 small mb-3" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('admin.login.post', [], false) }}" method="POST" id="adminLoginForm">
                @csrf

                <!-- Email / Username -->
                <div class="input-group-minimal">
                    <input type="text"
                           name="username"
                           id="username"
                           class="minimal-input"
                           placeholder="Email atau Username"
                           value="{{ old('username') }}"
                           required
                           autofocus
                           autocomplete="username">
                </div>

                <!-- Password -->
                <div class="input-group-minimal">
                    <input type="password"
                           name="password"
                           id="password"
                           class="minimal-input minimal-input-password"
                           placeholder="Password"
                           required
                           autocomplete="current-password">
                    <button type="button" class="btn-toggle-eye" id="togglePasswordBtn" aria-label="Tampilkan Password">
                        <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
                    </button>
                </div>

                <!-- Visual Captcha -->
                <div class="captcha-row">
                    <input type="text"
                           name="verification_code"
                           id="verification_code"
                           class="captcha-input"
                           placeholder="Kode verifikasi"
                           maxlength="6"
                           required
                           autocomplete="off">
                    <div class="captcha-box" id="captchaWrapper" title="Klik untuk ganti kode">
                        <img src="{{ route('admin.captcha') }}" id="captchaImg" alt="Kode Verifikasi">
                    </div>
                    <button type="button" class="btn-captcha-refresh" id="refreshCaptchaBtn" title="Ganti Kode Verifikasi" aria-label="Ganti Kode Verifikasi">
                        <i class="bi bi-arrow-clockwise fs-5"></i>
                    </button>
                </div>

                <!-- Remember & Forgot Password -->
                <div class="meta-row">
                    <label class="remember-check" for="rememberMe">
                        <input type="checkbox" name="remember" id="rememberMe">
                        <span>Ingat Saya</span>
                    </label>
                    <a href="javascript:void(0)" onclick="alert('Silakan hubungi Super Admin IT untuk mereset kata sandi akun Anda.')" class="forgot-link">
                        Lupa Password?
                    </a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-login-primary">
                    Login
                </button>
            </form>

            <!-- Bottom Divider & Quick Links -->
            <div class="divider-text">atau akses lainnya</div>

            <div class="alt-actions-grid">
                <a href="{{ url('/') }}" class="btn-alt-pill">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Portal Utama</span>
                </a>
                <a href="{{ route('pmb.login') }}" class="btn-alt-pill">
                    <i class="bi bi-mortarboard-fill"></i>
                    <span>Login Maba</span>
                </a>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets_portal/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Password Visibility Toggle
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (toggleBtn && passwordInput && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    toggleIcon.classList.toggle('bi-eye', isPassword);
                    toggleIcon.classList.toggle('bi-eye-slash', !isPassword);
                });
            }

            // Captcha Refresh
            const captchaImg = document.getElementById('captchaImg');
            const refreshBtn = document.getElementById('refreshCaptchaBtn');
            const captchaWrapper = document.getElementById('captchaWrapper');
            const inputField = document.getElementById('verification_code');

            function reloadCaptcha() {
                if (captchaImg) {
                    captchaImg.style.opacity = '0.5';
                    captchaImg.src = "{{ route('admin.captcha') }}?_t=" + Date.now();
                    captchaImg.onload = function () {
                        captchaImg.style.opacity = '1';
                    };
                }
                if (inputField) {
                    inputField.value = '';
                    inputField.focus();
                }
            }

            if (refreshBtn) refreshBtn.addEventListener('click', reloadCaptcha);
            if (captchaWrapper) captchaWrapper.addEventListener('click', reloadCaptcha);
        });
    </script>
</body>
</html>
