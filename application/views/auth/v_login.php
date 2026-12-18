<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Masuk | Chicken APP — Sistem Potong Ayam</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="theme-color" content="#6E1418" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <meta name="description" content="Portal Login Mobile Sistem Manajemen Rumah Potong Ayam" />
    <link rel="shortcut icon" href="<?php echo base_url('favicon.ico') ?>" />

    <!-- Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Existing Required Plugin Styles -->
    <link href="<?php echo base_url('assets/global/plugins/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('assets/global/plugins/bootstrap-toastr/toastr.min.css') ?>" rel="stylesheet" type="text/css" />

    <style>
        :root {
            --brand-dark: #4A0D10;
            --brand-primary: #7F1D1D;
            --brand-crimson: #991B1B;
            --brand-accent: #D97706;
            --brand-gold: #F59E0B;
            --brand-gold-soft: #FEF3C7;
            --surface-bg: #F6F3F0;
            --surface-card: #FFFFFF;
            --surface-input: #F9F7F5;
            --border-subtle: #E7E1DC;
            --text-primary: #1C1917;
            --text-secondary: #57534E;
            --text-muted: #8A817C;
            --danger: #DC2626;
            --danger-bg: #FEF2F2;
            --radius-xl: 28px;
            --radius-md: 14px;
            --radius-sm: 10px;
            --shadow-sheet: 0 -10px 40px rgba(74, 13, 16, 0.14);
            --shadow-btn: 0 10px 24px -6px rgba(127, 29, 29, 0.45);
        }

        *, *::before, *::after {
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--surface-bg);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            touch-action: manipulation;
        }

        /* Mobile App Shell */
        .mobile-shell {
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            display: flex;
            flex-direction: column;
            background: var(--surface-card);
            position: relative;
            overflow-x: hidden;
        }

        /* Top Atmospheric Hero Banner */
        .hero-header {
            position: relative;
            background:
                radial-gradient(circle at 88% 18%, rgba(245, 158, 11, 0.24) 0%, transparent 45%),
                radial-gradient(circle at 12% 85%, rgba(185, 28, 28, 0.45) 0%, transparent 50%),
                linear-gradient(155deg, #3D0A0D 0%, #6E1418 52%, #8F1D22 100%);
            padding: calc(env(safe-area-inset-top, 0px) + 34px) 24px 62px;
            color: #FFFFFF;
            overflow: hidden;
            flex-shrink: 0;
        }

        /* Subtle geometric pattern overlay */
        .hero-header::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.45;
            pointer-events: none;
        }

        /* Decorative subtle crest arc */
        .hero-header::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            border: 1px solid rgba(254, 243, 199, 0.14);
            top: -90px;
            right: -75px;
            pointer-events: none;
        }

        .hero-inner {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.11);
            border: 1px solid rgba(254, 243, 199, 0.22);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #FDE68A;
            margin-bottom: 18px;
        }

        .hero-badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #F59E0B;
            box-shadow: 0 0 8px #F59E0B;
        }

        /* Brand Emblem */
        .brand-emblem {
            width: 74px;
            height: 74px;
            border-radius: 22px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.05));
            border: 1px solid rgba(254, 243, 199, 0.3);
            box-shadow:
                0 14px 30px rgba(28, 5, 7, 0.35),
                inset 0 1px 1px rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        .brand-emblem svg {
            width: 44px;
            height: 44px;
            filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.25));
        }

        .brand-title {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #FFFFFF;
            line-height: 1.2;
        }

        .brand-title span {
            color: #FBBF24;
        }

        .brand-subtitle {
            margin: 6px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: rgba(255, 247, 237, 0.8);
            letter-spacing: 0.01em;
        }

        /* Main Sheet Card */
        .login-sheet {
            position: relative;
            z-index: 3;
            flex: 1;
            display: flex;
            flex-direction: column;
            background: var(--surface-card);
            border-top-left-radius: var(--radius-xl);
            border-top-right-radius: var(--radius-xl);
            margin-top: -28px;
            padding: 28px 24px calc(env(safe-area-inset-bottom, 0px) + 24px);
            box-shadow: var(--shadow-sheet);
        }

        .sheet-handle {
            width: 40px;
            height: 4px;
            border-radius: 999px;
            background: #E5DDD7;
            margin: -14px auto 22px;
        }

        .sheet-heading {
            margin: 0 0 4px;
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.015em;
        }

        .sheet-desc {
            margin: 0 0 22px;
            font-size: 13.5px;
            color: var(--text-secondary);
            line-height: 1.5;
        }

        /* Flash Alert */
        .flash-alert {
            background: var(--danger-bg);
            border: 1px solid #FECACA;
            color: #991B1B;
            border-radius: var(--radius-sm);
            padding: 12px 14px;
            font-size: 13px;
            line-height: 1.45;
            margin-bottom: 18px;
        }

        .flash-alert p {
            margin: 0;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 18px;
        }

        .field-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 7px;
            letter-spacing: 0.01em;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            width: 19px;
            height: 19px;
            color: var(--text-muted);
            pointer-events: none;
            transition: color 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-control {
            width: 100%;
            height: 52px;
            padding: 0 16px 0 46px;
            font-family: inherit;
            font-size: 15px; /* >= 15px/16px prevents iOS zoom on focus */
            font-weight: 500;
            color: var(--text-primary);
            background-color: var(--surface-input);
            border: 1.5px solid var(--border-subtle);
            border-radius: var(--radius-md);
            outline: none;
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            -webkit-appearance: none;
            appearance: none;
        }

        .form-control.has-toggle {
            padding-right: 48px;
        }

        .form-control::placeholder {
            color: #A8A09A;
            font-weight: 400;
        }

        .form-control:focus {
            background-color: #FFFFFF;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 4px rgba(127, 29, 29, 0.1);
        }

        .input-group:focus-within .input-icon {
            color: var(--brand-primary);
        }

        /* Validation Error State (compatible with main.setErrorForm) */
        .form-group.has-error .form-control {
            border-color: var(--danger);
            background-color: #FFFBFB;
        }

        .form-group.has-error .form-control:focus {
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.12);
        }

        .form-group.has-error .input-icon {
            color: var(--danger);
        }

        .help-block-error {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            font-weight: 500;
            color: var(--danger);
            padding-left: 2px;
        }

        /* Password Visibility Button */
        .toggle-password {
            position: absolute;
            right: 6px;
            width: 40px;
            height: 40px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .toggle-password:active {
            background-color: rgba(127, 29, 29, 0.08);
        }

        .toggle-password:hover {
            color: var(--brand-primary);
        }

        /* Remember Row */
        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 24px;
        }

        .remember-control {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            user-select: none;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .remember-control input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .remember-box {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            border: 1.5px solid #D1C7BF;
            background: var(--surface-input);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .remember-box svg {
            width: 12px;
            height: 12px;
            color: #FFFFFF;
            opacity: 0;
            transform: scale(0.7);
            transition: all 0.18s ease;
        }

        .remember-control input[type="checkbox"]:checked + .remember-box {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            box-shadow: 0 3px 8px rgba(127, 29, 29, 0.25);
        }

        .remember-control input[type="checkbox"]:checked + .remember-box svg {
            opacity: 1;
            transform: scale(1);
        }

        .helper-note {
            font-size: 12px;
            font-weight: 600;
            color: var(--brand-accent);
        }

        /* Primary Submit Button */
        .btn-login {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #8F1D22 0%, #6E1418 100%);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 15.5px;
            font-weight: 700;
            letter-spacing: 0.01em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            box-shadow: var(--shadow-btn);
            transition: transform 0.15s ease, box-shadow 0.2s ease, opacity 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.14) 0%, transparent 60%);
            pointer-events: none;
        }

        .btn-login:hover {
            box-shadow: 0 12px 28px -6px rgba(127, 29, 29, 0.55);
        }

        .btn-login:active {
            transform: scale(0.985);
        }

        .btn-login:disabled,
        .btn-login.disabled {
            opacity: 0.78;
            cursor: not-allowed;
            transform: none;
        }

        .btn-spinner {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2.5px solid rgba(255, 255, 255, 0.35);
            border-top-color: #FFFFFF;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            vertical-align: middle;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Operational Highlights Strip */
        .ops-strip {
            margin-top: 24px;
            padding: 14px 16px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #FFFBF5 0%, #FEF6EC 100%);
            border: 1px solid #F3E4D2;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ops-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #FFFFFF;
            border: 1px solid #F3DEC4;
            color: var(--brand-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(217, 119, 6, 0.08);
        }

        .ops-text {
            font-size: 12px;
            line-height: 1.45;
            color: var(--text-secondary);
        }

        .ops-text strong {
            display: block;
            font-size: 12.5px;
            color: var(--text-primary);
            margin-bottom: 1px;
        }

        /* Optional Secondary Forms */
        .forget-form,
        .register-form {
            display: none;
        }

        .secondary-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-outline {
            flex: 1;
            height: 48px;
            border-radius: var(--radius-md);
            border: 1.5px solid var(--border-subtle);
            background: #FFFFFF;
            color: var(--text-secondary);
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-secondary-submit {
            flex: 1.5;
            height: 48px;
            border-radius: var(--radius-md);
            border: none;
            background: var(--brand-primary);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .register-link-box {
            margin-top: 20px;
            text-align: center;
            font-size: 13.5px;
            color: var(--text-secondary);
        }

        .register-link-box a {
            color: var(--brand-primary);
            font-weight: 700;
            text-decoration: none;
        }

        /* Footer */
        .sheet-footer {
            margin-top: auto;
            padding-top: 26px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
        }

        .sheet-footer strong {
            color: var(--text-secondary);
            font-weight: 600;
        }

        /* Prevent iOS zoom on small mobile devices */
        @media (max-width: 519px) {
            .form-control {
                font-size: 16px;
            }
        }

        /* Centered Mobile Frame on Tablet & Desktop */
        @media (min-width: 520px) {
            body {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 28px 16px;
                background:
                    radial-gradient(circle at 20% 20%, rgba(127, 29, 29, 0.08) 0%, transparent 45%),
                    radial-gradient(circle at 80% 80%, rgba(217, 119, 6, 0.1) 0%, transparent 45%),
                    #EFEAE6;
            }

            .mobile-shell {
                min-height: auto;
                max-width: 420px;
                border-radius: 32px;
                overflow: hidden;
                box-shadow:
                    0 24px 60px rgba(74, 13, 16, 0.16),
                    0 4px 14px rgba(0, 0, 0, 0.06);
                border: 1px solid rgba(255, 255, 255, 0.7);
            }

            .hero-header {
                padding: 36px 28px 56px;
            }

            .login-sheet {
                padding: 28px 28px 26px;
            }
        }

        /* Subtle entrance animation */
        @keyframes slideUpFade {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-sheet {
            animation: slideUpFade 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .hide {
            display: none !important;
        }
    </style>
</head>
<body>
    <main class="mobile-shell">
        <!-- TOP HERO BRANDING -->
        <header class="hero-header">
            <div class="hero-inner">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    <span>Rumah Potong Ayam</span>
                </div>

                <!-- Custom Poultry / Rooster Crest SVG -->
                <div class="brand-emblem" aria-hidden="true">
                    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Subtle Gold Halo Ring -->
                        <circle cx="32" cy="32" r="28" stroke="url(#goldRing)" stroke-width="1.6" stroke-dasharray="4 3" opacity="0.75"/>
                        <!-- Modern Rooster / Chicken Silhouette -->
                        <path d="M43.5 23.2C44.8 20.6 43.2 17.6 40.4 17.5C39.6 15.1 36.8 14.3 34.9 15.8C33.4 13.7 30 14.4 29.4 16.9C27.2 16.8 25.5 18.8 26.2 20.9C23.5 22.8 22.2 26 22.4 29.5C19.6 29.3 16.7 28.1 14.7 25.8C13.8 29.6 15.1 33.9 18.3 36.6C16.6 36.7 15.2 36.4 14 35.8C15.2 39.8 18.7 42.9 23.2 43.8L22.5 48.2H26.4L27.5 44.3C29.4 44.5 31.3 44.4 33.1 44.1L34.3 48.2H38.2L37.1 42.8C42.2 40.7 45.7 35.8 45.8 30.1C45.8 28.5 45.5 27 45 25.7L49.5 24.1L45.1 22.2C44.6 22.5 44.1 22.8 43.5 23.2Z" fill="url(#roosterFill)"/>
                        <!-- Eye Highlight -->
                        <circle cx="40.2" cy="22.8" r="1.5" fill="#4A0D10"/>
                        <!-- Wattle Accent -->
                        <path d="M43.8 26.1C44.9 27.1 45.1 28.9 43.9 29.7C42.9 30.3 41.7 29.5 41.8 28.2C41.8 27.3 42.8 26.5 43.8 26.1Z" fill="#FBBF24"/>
                        <defs>
                            <linearGradient id="goldRing" x1="6" y1="6" x2="58" y2="58" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FDE68A"/>
                                <stop offset="1" stop-color="#D97706"/>
                            </linearGradient>
                            <linearGradient id="roosterFill" x1="16" y1="15" x2="48" y2="48" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FFFFFF"/>
                                <stop offset="1" stop-color="#FDE68A"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>

                <h1 class="brand-title">Chicken <span>APP</span></h1>
                <p class="brand-subtitle">Sistem Operasional &amp; Penjualan Potong Ayam</p>
            </div>
        </header>

        <!-- LOGIN BOTTOM SHEET -->
        <section class="login-sheet">
            <div class="sheet-handle" aria-hidden="true"></div>

            <!-- BEGIN LOGIN FORM -->
            <?= form_open(site_url('auth/login_action'), 'class="login-form" id="loginForm" novalidate', ''); ?>
                <h2 class="sheet-heading">Selamat Datang</h2>
                <p class="sheet-desc">Masuk menggunakan akun petugas untuk mengakses pencatatan stok, timbangan, dan transaksi.</p>

                <?php if ($this->session->flashdata('message')): ?>
                    <div class="flash-alert" role="alert">
                        <?php echo $this->session->flashdata('message'); ?>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label class="field-label" for="identity">Email / Username</label>
                    <div class="input-group">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input
                            id="identity"
                            name="identity"
                            type="text"
                            class="form-control"
                            placeholder="Masukkan email atau username"
                            autocomplete="username"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                        />
                    </div>
                </div>

                <div class="form-group">
                    <label class="field-label" for="password">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control has-toggle"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                        />
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan kata sandi">
                            <svg id="eyeIconShow" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg id="eyeIconHide" class="hide" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-meta">
                    <label class="remember-control">
                        <input type="checkbox" name="remember" value="1" />
                        <span class="remember-box" aria-hidden="true">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3.5 8.5 6.5 11.5 12.5 4.5"></polyline>
                            </svg>
                        </span>
                        <span>Ingat sesi saya</span>
                    </label>
                    <span class="helper-note">Akses Mobile</span>
                </div>

                <button
                    type="submit"
                    class="btn-login"
                    data-loading-text="<span class='btn-spinner'></span> Memverifikasi..."
                >
                    <span>Masuk ke Sistem</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>

                <div class="ops-strip">
                    <div class="ops-icon" aria-hidden="true">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <polyline points="9 12 11 14 15 10"></polyline>
                        </svg>
                    </div>
                    <div class="ops-text">
                        <strong>Koneksi Terenkripsi &amp; Terintegrasi</strong>
                        Data pemotongan, timbangan, dan kasir tercatat real-time.
                    </div>
                </div>

                <?php if ($this->config->item('auth_login_social')): ?>
                    <div class="register-link-box">
                        Belum punya akun? <a href="javascript:;" id="register-btn">Daftar Disini</a>
                    </div>
                <?php endif ?>
            <?= form_close(); ?>
            <!-- END LOGIN FORM -->

            <!-- BEGIN LUPA PASSWORD FORM -->
            <?= form_open(site_url('auth/forgot_password'), 'class="forget-form"', ''); ?>
                <h2 class="sheet-heading">Lupa Kata Sandi?</h2>
                <p class="sheet-desc">Masukkan email yang Anda gunakan untuk mereset kata sandi. Kode akan dikirim ke email Anda.</p>
                <div class="form-group">
                    <label class="field-label">Email</label>
                    <div class="input-group">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </span>
                        <input class="form-control" type="email" autocomplete="off" placeholder="Masukkan email terdaftar" name="email" />
                    </div>
                </div>
                <div class="secondary-actions">
                    <button type="button" id="back-btn" class="btn-outline">Kembali</button>
                    <button type="submit" class="btn-secondary-submit" data-loading-text="Mengirim...">Kirim Kode</button>
                </div>
            <?= form_close(); ?>
            <!-- END LUPA PASSWORD FORM -->

            <!-- BEGIN REGISTRATION FORM -->
            <?php if ($this->config->item('auth_login_social')): ?>
            <?= form_open(site_url('auth/create_user'), 'class="register-form"', ''); ?>
                <h2 class="sheet-heading">Daftar Akun</h2>
                <p class="sheet-desc">Lengkapi data diri dan detail akun Anda untuk mendaftar.</p>
                <div class="form-group">
                    <label class="field-label">Nama Lengkap</label>
                    <input class="form-control" style="padding-left: 16px;" type="text" placeholder="Nama lengkap" name="first_name" />
                </div>
                <div class="form-group">
                    <label class="field-label">No. HP / WhatsApp</label>
                    <input class="form-control" style="padding-left: 16px;" type="tel" placeholder="08xxxxxxxxxx" name="phone" />
                </div>
                <div class="form-group">
                    <label class="field-label">Email</label>
                    <input class="form-control" style="padding-left: 16px;" type="email" placeholder="nama@email.com" name="email" />
                </div>
                <div class="form-group">
                    <label class="field-label">Kata Sandi</label>
                    <input class="form-control" style="padding-left: 16px;" type="password" autocomplete="new-password" id="register_password" placeholder="Kata sandi" name="password" />
                </div>
                <div class="form-group">
                    <label class="field-label">Ulangi Kata Sandi</label>
                    <input class="form-control" style="padding-left: 16px;" type="password" autocomplete="new-password" placeholder="Ulangi kata sandi" name="password_confirm" />
                </div>
                <div class="secondary-actions">
                    <button type="button" id="register-back-btn" class="btn-outline">Kembali</button>
                    <button type="submit" id="register-submit-btn" class="btn-secondary-submit" data-loading-text="Mendaftar...">Daftar</button>
                </div>
            <?= form_close(); ?>
            <?php endif ?>
            <!-- END REGISTRATION FORM -->

            <footer class="sheet-footer">
                &copy; <?= date('Y') ?> <strong>Chicken APP</strong> &middot; Manajemen Potong Ayam
            </footer>
        </section>
    </main>

    <!-- CORE & PAGE SCRIPTS (Compatible with existing Auth & main.submitAjax) -->
    <script src="<?php echo base_url('assets/global/plugins/jquery.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/bootstrap/js/bootstrap.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/jquery-validation/js/jquery.validate.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/sweetalert2/sweetalert2.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/bootstrap-toastr/toastr.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/scripts/main.js') ?>" type="text/javascript"></script>

    <script>
        (function ($) {
            // Toggle password visibility
            $('#togglePassword').on('click', function () {
                var $pwd = $('#password');
                var isPassword = $pwd.attr('type') === 'password';
                $pwd.attr('type', isPassword ? 'text' : 'password');
                $('#eyeIconShow').toggleClass('hide', isPassword);
                $('#eyeIconHide').toggleClass('hide', !isPassword);
                $(this).attr('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });

            // Clear field error state on input
            $('.form-control').on('input', function () {
                var $group = $(this).closest('.form-group');
                $group.removeClass('has-error');
                $group.find('.help-block-error').remove();
            });

            // Enter key submit
            $('.login-form input').on('keypress', function (e) {
                if (e.which === 13) {
                    e.preventDefault();
                    $('.login-form').trigger('submit');
                }
            });

            // AJAX form submission via existing main.js handler
            $('form').on('submit', function (e) {
                e.preventDefault();
                main.submitAjax($(this));
            });

            // Form switchers (if enabled)
            $('#back-btn').on('click', function () {
                $('.forget-form').hide();
                $('.login-form').fadeIn(200);
            });

            $('#register-btn').on('click', function () {
                $('.login-form').hide();
                $('.register-form').fadeIn(200);
            });

            $('#register-back-btn').on('click', function () {
                $('.register-form').hide();
                $('.login-form').fadeIn(200);
            });
        })(jQuery);
    </script>
</body>
</html>
