<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title><?= htmlspecialchars($title ?? 'Dashboard | Chicken APP', ENT_QUOTES, 'UTF-8') ?></title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="theme-color" content="#4A0D10" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <style>
        :root {
            --brand-dark: #4A0D10;
            --brand-primary: #7F1D1D;
            --brand-crimson: #991B1B;
            --brand-accent: #D97706;
            --brand-gold: #F59E0B;
            --surface-bg: #FAF7F5;
            --surface-card: #FFFFFF;
            --border-subtle: #EFE8E2;
            --text-primary: #1C1917;
            --text-secondary: #57534E;
            --text-muted: #8A817C;
            --emerald-bg: #ECFDF5;
            --emerald-text: #047857;
            --amber-bg: #FFFBEB;
            --amber-text: #B45309;
            --crimson-bg: #FEF2F2;
            --crimson-text: #B91C1C;
            --blue-bg: #EFF6FF;
            --blue-text: #1D4ED8;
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
            background: var(--surface-bg);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
            touch-action: manipulation;
        }

        /* Mobile-first App Shell */
        .app-shell {
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
            background: var(--surface-bg);
            position: relative;
            display: flex;
            flex-direction: column;
            padding-bottom: calc(84px + env(safe-area-inset-bottom, 0px));
        }

        @media (min-width: 520px) {
            body {
                background:
                    radial-gradient(circle at 18% 18%, rgba(127, 29, 29, 0.08) 0%, transparent 45%),
                    radial-gradient(circle at 82% 82%, rgba(217, 119, 6, 0.1) 0%, transparent 45%),
                    #ECE6E1;
                padding: 18px 0;
            }

            .app-shell {
                min-height: calc(100vh - 36px);
                border-radius: 32px;
                overflow: hidden;
                box-shadow: 0 24px 60px rgba(74, 13, 16, 0.15);
                border: 1px solid rgba(255, 255, 255, 0.8);
            }
        }

        /* Tab Animation */
        .tab-panel {
            display: none;
            animation: fadeSlide 0.22s ease-out;
        }

        .tab-panel.active {
            display: block;
        }

        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Hero Header */
        .hero-header {
            background:
                radial-gradient(circle at 90% 18%, rgba(245, 158, 11, 0.22) 0%, transparent 42%),
                linear-gradient(155deg, #3D0A0D 0%, #6E1418 55%, #991B1B 100%);
            color: #FFFFFF;
            padding: calc(env(safe-area-inset-top, 0px) + 18px) 20px 56px;
            position: relative;
            overflow: hidden;
        }

        .hero-header::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 1px solid rgba(254, 243, 199, 0.14);
            top: -64px;
            right: -54px;
            pointer-events: none;
        }

        .sub-header {
            background: linear-gradient(155deg, #3D0A0D 0%, #6E1418 70%, #8F1D22 100%);
            color: #FFFFFF;
            padding: calc(env(safe-area-inset-top, 0px) + 20px) 20px 22px;
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: relative;
            z-index: 2;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .avatar-box {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(254, 243, 199, 0.32);
            color: #FDE68A;
            font-size: 14px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .user-meta {
            min-width: 0;
        }

        .user-meta span {
            display: block;
            font-size: 11.5px;
            color: rgba(254, 243, 199, 0.85);
            font-weight: 500;
        }

        .user-meta strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-top: 1px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .pill-btn {
            height: 36px;
            padding: 0 11px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.12);
            color: #FEF3C7;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            cursor: pointer;
        }

        .notif-dot {
            position: absolute;
            top: 7px;
            right: 8px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #F59E0B;
            box-shadow: 0 0 0 2px #6E1418;
        }

        /* Revenue Summary */
        .hero-revenue {
            margin-top: 22px;
            position: relative;
            z-index: 2;
        }

        .revenue-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: rgba(255, 247, 237, 0.8);
        }

        .trend-pill {
            padding: 3px 9px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(110, 231, 183, 0.3);
            color: #A7F3D0;
            font-size: 11.5px;
            font-weight: 700;
        }

        .revenue-amount {
            margin: 6px 0 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.025em;
            font-variant-numeric: tabular-nums;
        }

        .kpi-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
        }

        .kpi-item {
            padding-left: 10px;
            border-left: 1px solid rgba(255, 255, 255, 0.16);
        }

        .kpi-item:first-child {
            padding-left: 0;
            border-left: none;
        }

        .kpi-item small {
            display: block;
            font-size: 11.5px;
            color: rgba(255, 247, 237, 0.75);
        }

        .kpi-item strong {
            display: block;
            font-size: 15px;
            font-weight: 800;
            margin-top: 3px;
            font-variant-numeric: tabular-nums;
        }

        .kpi-item strong em {
            font-style: normal;
            font-size: 11.5px;
            font-weight: 500;
            color: #FDE68A;
        }

        /* Sections & Cards */
        .section-wrap {
            padding: 0 16px;
        }

        .floating-actions {
            margin-top: -32px;
            position: relative;
            z-index: 3;
        }

        .card {
            background: var(--surface-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 16px;
            box-shadow: 0 6px 20px rgba(74, 13, 16, 0.04);
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            text-align: center;
        }

        .quick-btn {
            border: none;
            background: transparent;
            padding: 4px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            font-family: inherit;
        }

        .quick-btn:active .quick-icon {
            transform: scale(0.93);
        }

        .quick-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.15s ease;
        }

        .quick-btn span {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        /* 2-Column Stat Cards */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 14px;
        }

        .stat-card {
            text-align: left;
            background: var(--surface-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 14px;
            cursor: pointer;
            font-family: inherit;
            transition: transform 0.15s ease;
        }

        .stat-card:active {
            transform: scale(0.98);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
        }

        .stat-icon {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-badge {
            font-size: 11.5px;
            font-weight: 700;
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
            margin: 10px 0 2px;
        }

        .stat-value {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0;
            font-variant-numeric: tabular-nums;
        }

        /* Chart Card */
        .mt-14 { margin-top: 14px; }
        .mt-18 { margin-top: 18px; }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 14px;
        }

        .card-title {
            margin: 0;
            font-size: 14.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .card-sub {
            margin: 2px 0 0;
            font-size: 12px;
            color: var(--text-muted);
        }

        .segment-toggle {
            display: inline-flex;
            background: #F4EFEA;
            padding: 3px;
            border-radius: 11px;
        }

        .segment-btn {
            border: none;
            background: transparent;
            color: var(--text-secondary);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .segment-btn.active-jual {
            background: var(--brand-primary);
            color: #FFFFFF;
        }

        .segment-btn.active-beli {
            background: var(--brand-accent);
            color: #FFFFFF;
        }

        .bar-chart {
            height: 132px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 8px;
            padding: 12px 4px 0;
        }

        .bar-col {
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .bar-val {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-muted);
            font-variant-numeric: tabular-nums;
        }

        .bar-val.latest {
            color: var(--text-primary);
        }

        .bar-stick {
            width: 100%;
            max-width: 34px;
            border-radius: 8px 8px 3px 3px;
            transition: height 0.3s ease;
        }

        .bar-label {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .bar-label.latest {
            color: var(--brand-primary);
            font-weight: 700;
        }

        /* Section Title Row */
        .section-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 18px 0 10px;
        }

        .section-row h3 {
            margin: 0;
            font-size: 14.5px;
            font-weight: 700;
        }

        .link-btn {
            border: none;
            background: transparent;
            color: var(--brand-crimson);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            padding: 0;
        }

        /* Transaction Item Cards */
        .tx-stack {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .tx-card {
            background: var(--surface-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 13px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            cursor: pointer;
            transition: transform 0.15s ease;
        }

        .tx-card:active {
            transform: scale(0.99);
        }

        .tx-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .tx-badge {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .tx-info {
            min-width: 0;
        }

        .tx-name {
            margin: 0;
            font-size: 13.5px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .tx-meta {
            margin: 3px 0 0;
            font-size: 12px;
            color: var(--text-muted);
        }

        .tx-right {
            text-align: right;
            flex-shrink: 0;
        }

        .tx-amount {
            margin: 0;
            font-size: 13.5px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .status-pill {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .pill-lunas { background: var(--emerald-bg); color: var(--emerald-text); }
        .pill-tempo { background: var(--amber-bg); color: var(--amber-text); }

        /* Search & Filters */
        .search-box {
            margin-top: 14px;
            position: relative;
        }

        .search-box svg {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
        }

        .search-input {
            width: 100%;
            height: 42px;
            padding: 0 14px 0 40px;
            border-radius: 13px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.14);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.68);
        }

        .filter-row {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding: 14px 16px 4px;
            scrollbar-width: none;
        }

        .filter-row::-webkit-scrollbar { display: none; }

        .filter-pill {
            border: 1px solid var(--border-subtle);
            background: var(--surface-card);
            color: var(--text-secondary);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 999px;
            white-space: nowrap;
            cursor: pointer;
        }

        .filter-pill.active {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #FFFFFF;
        }

        /* Period Tabs in Laporan */
        .period-bar {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
            background: rgba(0, 0, 0, 0.22);
            padding: 4px;
            border-radius: 13px;
            margin-top: 14px;
        }

        .period-btn {
            border: none;
            background: transparent;
            color: rgba(255, 255, 255, 0.82);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            padding: 8px 0;
            border-radius: 10px;
            cursor: pointer;
        }

        .period-btn.active {
            background: #FFFFFF;
            color: var(--brand-primary);
        }

        /* Menu List Card */
        .list-card {
            background: var(--surface-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            overflow: hidden;
        }

        .list-item {
            width: 100%;
            border: none;
            background: transparent;
            padding: 15px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid #F4EFEA;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
            color: var(--text-primary);
        }

        .list-item:last-child {
            border-bottom: none;
        }

        .list-item:active {
            background: #FAF7F5;
        }

        .list-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .list-tag {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            font-size: 11.5px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .list-title {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
        }

        .list-desc {
            margin: 2px 0 0;
            font-size: 12px;
            color: var(--text-muted);
        }

        .btn-logout {
            display: block;
            width: 100%;
            margin-top: 14px;
            padding: 15px;
            border-radius: 16px;
            background: var(--crimson-bg);
            border: 1px solid #FECACA;
            color: var(--crimson-text);
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        /* Bottom Navigation Bar */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid #ECE4DD;
            padding: 8px 8px calc(10px + env(safe-area-inset-bottom, 0px));
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 40;
        }

        @media (min-width: 520px) {
            .bottom-nav {
                bottom: 18px;
                border-bottom-left-radius: 32px;
                border-bottom-right-radius: 32px;
            }
        }

        .nav-btn {
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-family: inherit;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            width: 64px;
            cursor: pointer;
            padding: 2px 0;
        }

        .nav-btn span {
            font-size: 11.5px;
            font-weight: 600;
        }

        .nav-btn.active {
            color: var(--brand-primary);
        }

        .nav-btn.active span {
            font-weight: 700;
        }

        .fab-btn {
            width: 56px;
            height: 56px;
            margin-top: -30px;
            border-radius: 18px;
            border: 4px solid var(--surface-bg);
            background: linear-gradient(135deg, #991B1B 0%, #6E1418 100%);
            color: #FFFFFF;
            box-shadow: 0 10px 22px rgba(127, 29, 29, 0.42);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.15s ease;
        }

        .fab-btn:active {
            transform: scale(0.94);
        }

        /* Quick Action Bottom Sheet */
        .sheet-overlay {
            position: fixed;
            inset: 0;
            background: rgba(28, 25, 23, 0.5);
            backdrop-filter: blur(2px);
            z-index: 60;
            display: none;
            align-items: flex-end;
            justify-content: center;
        }

        .sheet-overlay.open {
            display: flex;
        }

        .sheet-box {
            width: 100%;
            max-width: 480px;
            background: #FFFFFF;
            border-top-left-radius: 28px;
            border-top-right-radius: 28px;
            padding: 12px 20px calc(24px + env(safe-area-inset-bottom, 0px));
            animation: sheetUp 0.24s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes sheetUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }

        .sheet-handle {
            width: 42px;
            height: 4px;
            border-radius: 999px;
            background: #E5DDD7;
            margin: 0 auto 14px;
        }

        .sheet-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 14px;
        }

        .sheet-action {
            border-radius: 18px;
            padding: 15px;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
            transition: transform 0.15s ease;
        }

        .sheet-action:active {
            transform: scale(0.97);
        }

        .sheet-action strong {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
        }

        .sheet-action span {
            display: block;
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 3px;
        }

        /* Toast */
        .toast {
            position: fixed;
            top: calc(env(safe-area-inset-top, 0px) + 16px);
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 32px);
            max-width: 420px;
            background: rgba(28, 25, 23, 0.94);
            color: #FFFFFF;
            padding: 12px 16px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            z-index: 80;
            display: none;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.22);
        }

        .toast.show {
            display: block;
        }
    </style>
</head>
<body>
    <main class="app-shell">

        <!-- ==================== TAB 1: BERANDA ==================== -->
        <section id="tab-home" class="tab-panel active">
            <header class="hero-header">
                <div class="top-bar">
                    <div class="user-chip">
                        <div class="avatar-box"><?= htmlspecialchars($user_initial ?? 'CA', ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="user-meta">
                            <span>Rumah Potong Ayam</span>
                            <strong><?= htmlspecialchars($user_name ?? 'Petugas RPA', ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($user_role ?? 'Admin', ENT_QUOTES, 'UTF-8') ?></strong>
                        </div>
                    </div>
                    <div class="header-actions">
                        <button type="button" class="pill-btn" onclick="switchTab('menu')">RPA</button>
                        <button type="button" class="icon-btn" aria-label="Notifikasi" onclick="showToast('Semua sistem operasional RPA berjalan normal')">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span class="notif-dot"></span>
                        </button>
                    </div>
                </div>

                <div class="hero-revenue">
                    <div class="revenue-top">
                        <span>Ringkasan Penjualan Hari Ini</span>
                        <span class="trend-pill">+12,4%</span>
                    </div>
                    <p class="revenue-amount">Rp 38.450.000</p>

                    <div class="kpi-strip">
                        <div class="kpi-item">
                            <small>Dipotong</small>
                            <strong>640 <em>ekor</em></strong>
                        </div>
                        <div class="kpi-item">
                            <small>Tonase Jual</small>
                            <strong>1.180 <em>kg</em></strong>
                        </div>
                        <div class="kpi-item">
                            <small>Stok Karkas</small>
                            <strong>215 <em>kg</em></strong>
                        </div>
                    </div>
                </div>
            </header>

            <div class="section-wrap floating-actions">
                <div class="card">
                    <div class="quick-grid">
                        <button type="button" class="quick-btn" onclick="openSheet()">
                            <div class="quick-icon" style="background: var(--crimson-bg); color: var(--crimson-text);">
                                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <span>Jual</span>
                        </button>
                        <a href="<?= site_url('beliayam') ?>" class="quick-btn" style="text-decoration:none;">
                            <div class="quick-icon" style="background: var(--amber-bg); color: var(--amber-text);">
                                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <span>Beli</span>
                        </a>
                        <button type="button" class="quick-btn" onclick="switchTab('transaksi')">
                            <div class="quick-icon" style="background: var(--emerald-bg); color: var(--emerald-text);">
                                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <span>Kas</span>
                        </button>
                        <button type="button" class="quick-btn" onclick="switchTab('laporan')">
                            <div class="quick-icon" style="background: var(--blue-bg); color: var(--blue-text);">
                                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </div>
                            <span>Laporan</span>
                        </button>
                    </div>
                </div>

                <!-- Hutang & Piutang -->
                <div class="stat-grid">
                    <button type="button" class="stat-card" onclick="showToast('Ringkasan Hutang Supplier')">
                        <div class="stat-top">
                            <span class="stat-icon" style="background: var(--crimson-bg); color: var(--crimson-text);">
                                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            </span>
                            <span class="stat-badge" style="color: var(--crimson-text);">5 supplier</span>
                        </div>
                        <p class="stat-label">Hutang Supplier</p>
                        <p class="stat-value">Rp 42,5 jt</p>
                    </button>

                    <button type="button" class="stat-card" onclick="showToast('Ringkasan Piutang Pelanggan')">
                        <div class="stat-top">
                            <span class="stat-icon" style="background: var(--amber-bg); color: var(--amber-text);">
                                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                            </span>
                            <span class="stat-badge" style="color: var(--amber-text);">12 mitra</span>
                        </div>
                        <p class="stat-label">Piutang Pelanggan</p>
                        <p class="stat-value">Rp 28,7 jt</p>
                    </button>
                </div>

                <!-- Grafik Tonase -->
                <div class="card mt-14">
                    <div class="card-head">
                        <div>
                            <h3 class="card-title">Grafik Tonase Bulanan</h3>
                            <p id="chartSub" class="card-sub">Penjualan Karkas (Ton)</p>
                        </div>
                        <div class="segment-toggle">
                            <button type="button" id="btnJual" class="segment-btn active-jual" onclick="setChartMode('jual')">Jual</button>
                            <button type="button" id="btnBeli" class="segment-btn" onclick="setChartMode('beli')">Beli</button>
                        </div>
                    </div>
                    <div id="barChart" class="bar-chart"></div>
                </div>

                <!-- Transaksi Terbaru -->
                <div class="section-row">
                    <h3>Transaksi Terbaru</h3>
                    <button type="button" class="link-btn" onclick="switchTab('transaksi')">Lihat Semua</button>
                </div>
                <div id="homeTxList" class="tx-stack"></div>
            </div>
        </section>

        <!-- ==================== TAB 2: TRANSAKSI ==================== -->
        <section id="tab-transaksi" class="tab-panel">
            <header class="sub-header">
                <h2 style="margin:0; font-size:19px; font-weight:800;">Transaksi Harian</h2>
                <p style="margin:4px 0 0; font-size:12.5px; color:rgba(254,243,199,0.82);">Penjualan karkas, pembelian ayam hidup &amp; status pembayaran</p>
                <div class="search-box">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    <input type="text" id="txSearch" class="search-input" placeholder="Cari pelanggan atau supplier..." oninput="renderAllTx()" />
                </div>
            </header>

            <div class="filter-row">
                <button type="button" class="filter-pill active" onclick="setTxFilter('all', this)">Semua</button>
                <button type="button" class="filter-pill" onclick="setTxFilter('jual', this)">Penjualan</button>
                <button type="button" class="filter-pill" onclick="setTxFilter('beli', this)">Pembelian</button>
                <button type="button" class="filter-pill" onclick="setTxFilter('tempo', this)">Tempo</button>
            </div>

            <div class="section-wrap mt-14">
                <div id="allTxList" class="tx-stack"></div>
            </div>
        </section>

        <!-- ==================== TAB 3: LAPORAN ==================== -->
        <section id="tab-laporan" class="tab-panel">
            <header class="sub-header">
                <h2 style="margin:0; font-size:19px; font-weight:800;">Laporan Keuangan</h2>
                <p style="margin:4px 0 0; font-size:12.5px; color:rgba(254,243,199,0.82);">Laba rugi, arus kas &amp; stok karkas RPA</p>
                <div class="period-bar">
                    <button type="button" class="period-btn active" onclick="setPeriod('harian', this)">Harian</button>
                    <button type="button" class="period-btn" onclick="setPeriod('bulanan', this)">Bulanan</button>
                    <button type="button" class="period-btn" onclick="setPeriod('tahunan', this)">Tahunan</button>
                </div>
            </header>

            <div class="section-wrap mt-14">
                <div class="card">
                    <div class="revenue-top" style="color: var(--text-muted);">
                        <span>Estimasi Laba Bersih</span>
                        <span class="status-pill pill-lunas" style="margin:0;">Margin 14,8%</span>
                    </div>
                    <p id="repProfit" class="revenue-amount" style="color: var(--text-primary); font-size: 24px;">Rp 5.690.000</p>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:14px; padding-top:12px; border-top:1px solid #F4EFEA;">
                        <div>
                            <small style="font-size:12px; color:var(--text-muted);">Kas Masuk</small>
                            <strong id="repIn" style="display:block; font-size:14.5px; color:var(--emerald-text); margin-top:2px;">Rp 38.450.000</strong>
                        </div>
                        <div>
                            <small style="font-size:12px; color:var(--text-muted);">Kas Keluar</small>
                            <strong id="repOut" style="display:block; font-size:14.5px; color:var(--crimson-text); margin-top:2px;">Rp 32.760.000</strong>
                        </div>
                    </div>
                </div>

                <div class="list-card mt-14">
                    <button type="button" class="list-item" onclick="showToast('Menu Laporan Kas Potong')">
                        <div class="list-left">
                            <span class="list-tag" style="background: var(--emerald-bg); color: var(--emerald-text);">KAS</span>
                            <div>
                                <p class="list-title">Laporan Kas Potong</p>
                                <p class="list-desc">Arus kas masuk &amp; biaya operasional</p>
                            </div>
                        </div>
                        <svg width="17" height="17" fill="none" stroke="#A8A29E" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <a href="<?= site_url('laporanlabarugi') ?>" class="list-item" style="text-decoration:none;">
                        <div class="list-left">
                            <span class="list-tag" style="background: var(--crimson-bg); color: var(--crimson-text);">L/R</span>
                            <div>
                                <p class="list-title">Laba Rugi RPA</p>
                                <p class="list-desc">Rekapitulasi harian, bulanan &amp; tahunan</p>
                            </div>
                        </div>
                        <svg width="17" height="17" fill="none" stroke="#A8A29E" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <button type="button" class="list-item" onclick="showToast('Menu Piutang & Hutang')">
                        <div class="list-left">
                            <span class="list-tag" style="background: var(--amber-bg); color: var(--amber-text);">H/P</span>
                            <div>
                                <p class="list-title">Hutang &amp; Piutang</p>
                                <p class="list-desc">Monitoring tempo supplier &amp; pelanggan</p>
                            </div>
                        </div>
                        <svg width="17" height="17" fill="none" stroke="#A8A29E" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="button" class="list-item" onclick="showToast('Menu Stok Karkas & Barang')">
                        <div class="list-left">
                            <span class="list-tag" style="background: var(--blue-bg); color: var(--blue-text);">STK</span>
                            <div>
                                <p class="list-title">Stok Karkas &amp; Barang</p>
                                <p class="list-desc">Stok masuk, pemotongan &amp; keluar</p>
                            </div>
                        </div>
                        <svg width="17" height="17" fill="none" stroke="#A8A29E" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </section>

        <!-- ==================== TAB 4: MENU / PROFIL ==================== -->
        <section id="tab-menu" class="tab-panel">
            <header class="sub-header">
                <div class="user-chip">
                    <div class="avatar-box" style="width:48px; height:48px; font-size:16px;"><?= htmlspecialchars($user_initial ?? 'CA', ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="user-meta">
                        <strong style="font-size:16px;"><?= htmlspecialchars($user_name ?? 'Petugas RPA', ENT_QUOTES, 'UTF-8') ?></strong>
                        <span><?= htmlspecialchars($user_role ?? 'Operasional', ENT_QUOTES, 'UTF-8') ?><?= !empty($user_email) ? ' · ' . htmlspecialchars($user_email, ENT_QUOTES, 'UTF-8') : '' ?></span>
                    </div>
                </div>
            </header>

            <div class="section-wrap mt-14">
                <div class="list-card">
                    <button type="button" class="list-item" onclick="showToast('Master Barang & Harga')">
                        <span class="list-title">Master Barang &amp; Harga</span>
                        <svg width="17" height="17" fill="none" stroke="#A8A29E" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="button" class="list-item" onclick="showToast('Data Supplier & Pelanggan')">
                        <span class="list-title">Supplier &amp; Pelanggan</span>
                        <svg width="17" height="17" fill="none" stroke="#A8A29E" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="button" class="list-item" onclick="showToast('Pengaturan Toko & Printer 58mm')">
                        <span class="list-title">Pengaturan Toko &amp; Printer 58mm</span>
                        <svg width="17" height="17" fill="none" stroke="#A8A29E" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <a href="<?= site_url('auth/change_password') ?>" class="list-item" style="text-decoration:none;">
                        <span class="list-title">Ubah Kata Sandi</span>
                        <svg width="17" height="17" fill="none" stroke="#A8A29E" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <a href="<?= site_url('auth/logout') ?>" class="btn-logout">Keluar Akun</a>
            </div>
        </section>

        <!-- BOTTOM NAVIGATION -->
        <nav class="bottom-nav" aria-label="Navigasi Utama">
            <button type="button" class="nav-btn active" data-nav="home" onclick="switchTab('home')">
                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Beranda</span>
            </button>

            <button type="button" class="nav-btn" data-nav="transaksi" onclick="switchTab('transaksi')">
                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Transaksi</span>
            </button>

            <button type="button" class="fab-btn" aria-label="Catat Cepat" onclick="openSheet()">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            </button>

            <button type="button" class="nav-btn" data-nav="laporan" onclick="switchTab('laporan')">
                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                <span>Laporan</span>
            </button>

            <button type="button" class="nav-btn" data-nav="menu" onclick="switchTab('menu')">
                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span>Menu</span>
            </button>
        </nav>
    </main>

    <!-- QUICK ACTION BOTTOM SHEET -->
    <div id="quickSheet" class="sheet-overlay" onclick="closeSheet()">
        <div class="sheet-box" onclick="event.stopPropagation()">
            <div class="sheet-handle"></div>
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <h3 style="margin:0; font-size:16px; font-weight:800;">Catat Cepat</h3>
                    <p style="margin:2px 0 0; font-size:12px; color:var(--text-muted);">Pilih transaksi operasional potong ayam</p>
                </div>
                <button type="button" onclick="closeSheet()" style="width:32px; height:32px; border:none; border-radius:999px; background:#F4EFEA; color:var(--text-secondary); font-weight:700; cursor:pointer;">✕</button>
            </div>
            <div class="sheet-grid">
                <button type="button" class="sheet-action" style="background:var(--crimson-bg); border:1px solid #FECACA;" onclick="closeSheet(); showToast('Siap buka form Penjualan Karkas')">
                    <strong style="color:var(--crimson-text);">Penjualan Karkas</strong>
                    <span>Timbang &amp; cetak nota 58mm</span>
                </button>
                <a href="<?= site_url('beliayam') ?>" class="sheet-action" style="background:var(--amber-bg); border:1px solid #FDE68A; text-decoration:none; display:block;">
                    <strong style="color:var(--amber-text);">Beli Ayam Hidup</strong>
                    <span>Input DO &amp; timbang masuk</span>
                </a>
                <button type="button" class="sheet-action" style="background:var(--emerald-bg); border:1px solid #A7F3D0;" onclick="closeSheet(); showToast('Siap buka form Terima Piutang')">
                    <strong style="color:var(--emerald-text);">Terima Piutang</strong>
                    <span>Pelunasan pelanggan</span>
                </button>
                <button type="button" class="sheet-action" style="background:var(--blue-bg); border:1px solid #BFDBFE;" onclick="closeSheet(); showToast('Siap buka form Kas Operasional')">
                    <strong style="color:var(--blue-text);">Kas Operasional</strong>
                    <span>Es, plastik &amp; upah potong</span>
                </button>
            </div>
        </div>
    </div>

    <div id="toast" class="toast" role="status" aria-live="polite"></div>

    <script>
        var chartData = {
            jual: [
                { m: 'Jul', v: 18.2 },
                { m: 'Agu', v: 22.5 },
                { m: 'Sep', v: 19.8 },
                { m: 'Okt', v: 25.4 },
                { m: 'Nov', v: 28.1 },
                { m: 'Des', v: 31.6 }
            ],
            beli: [
                { m: 'Jul', v: 20.4 },
                { m: 'Agu', v: 24.1 },
                { m: 'Sep', v: 21.6 },
                { m: 'Okt', v: 27.0 },
                { m: 'Nov', v: 29.8 },
                { m: 'Des', v: 33.9 }
            ]
        };

        var transactions = [
            { type: 'jual', status: 'Lunas', name: 'RM Ayam Bakar Berkah', meta: '145 kg · 82 ekor · 09:15', amount: 'Rp 4.785.000', code: 'JL' },
            { type: 'beli', status: 'Tempo', name: 'Kandang Mitra Jaya', meta: '520 kg hidup · 06:40', amount: 'Rp 11.440.000', code: 'BL' },
            { type: 'jual', status: 'Tempo', name: 'Catering Ibu Sari', meta: '95 kg · 54 ekor · 08:20', amount: 'Rp 3.135.000', code: 'JL' },
            { type: 'jual', status: 'Lunas', name: 'Pasar Induk Blok C', meta: '210 kg · 118 ekor · 05:30', amount: 'Rp 6.930.000', code: 'JL' },
            { type: 'beli', status: 'Lunas', name: 'PT Unggas Sejahtera', meta: '380 kg hidup · Kemarin', amount: 'Rp 8.360.000', code: 'BL' }
        ];

        var reportData = {
            harian: { profit: 'Rp 5.690.000', inVal: 'Rp 38.450.000', outVal: 'Rp 32.760.000' },
            bulanan: { profit: 'Rp 148.200.000', inVal: 'Rp 982.500.000', outVal: 'Rp 834.300.000' },
            tahunan: { profit: 'Rp 1.640.000.000', inVal: 'Rp 11,2 Miliar', outVal: 'Rp 9,56 Miliar' }
        };

        var activeTxFilter = 'all';

        function setChartMode(mode) {
            var data = chartData[mode];
            var max = Math.max.apply(null, data.map(function (d) { return d.v; }));
            var isJual = mode === 'jual';

            document.getElementById('chartSub').textContent = isJual ? 'Penjualan Karkas (Ton)' : 'Pembelian Ayam Hidup (Ton)';
            document.getElementById('btnJual').className = 'segment-btn' + (isJual ? ' active-jual' : '');
            document.getElementById('btnBeli').className = 'segment-btn' + (!isJual ? ' active-beli' : '');

            document.getElementById('barChart').innerHTML = data.map(function (d, i) {
                var isLast = i === data.length - 1;
                var pct = Math.max(Math.round((d.v / max) * 72), 16);
                var bg = isJual
                    ? (isLast ? 'linear-gradient(180deg, #991B1B 0%, #6E1418 100%)' : '#F1D4D4')
                    : (isLast ? 'linear-gradient(180deg, #F59E0B 0%, #B45309 100%)' : '#FDE68A');

                return '<div class="bar-col">' +
                    '<span class="bar-val' + (isLast ? ' latest' : '') + '">' + d.v + '</span>' +
                    '<div class="bar-stick" style="height:' + pct + '%; background:' + bg + ';"></div>' +
                    '<span class="bar-label' + (isLast ? ' latest' : '') + '">' + d.m + '</span>' +
                '</div>';
            }).join('');
        }

        function txCardHtml(t) {
            var badgeBg = t.type === 'jual' ? 'background:var(--crimson-bg); color:var(--crimson-text);' : 'background:var(--amber-bg); color:var(--amber-text);';
            var pillCls = t.status === 'Lunas' ? 'pill-lunas' : 'pill-tempo';

            return '<div class="tx-card" onclick="showToast(\'Nota: ' + t.name + '\')">' +
                '<div class="tx-left">' +
                    '<div class="tx-badge" style="' + badgeBg + '">' + t.code + '</div>' +
                    '<div class="tx-info">' +
                        '<p class="tx-name">' + t.name + '</p>' +
                        '<p class="tx-meta">' + t.meta + '</p>' +
                    '</div>' +
                '</div>' +
                '<div class="tx-right">' +
                    '<p class="tx-amount">' + t.amount + '</p>' +
                    '<span class="status-pill ' + pillCls + '">' + t.status + '</span>' +
                '</div>' +
            '</div>';
        }

        function renderAllTx() {
            var q = (document.getElementById('txSearch').value || '').toLowerCase();
            var filtered = transactions.filter(function (t) {
                var matchFilter = activeTxFilter === 'all' ||
                    (activeTxFilter === 'tempo' ? t.status === 'Tempo' : t.type === activeTxFilter);
                var matchQuery = !q || t.name.toLowerCase().indexOf(q) !== -1 || t.meta.toLowerCase().indexOf(q) !== -1;
                return matchFilter && matchQuery;
            });

            document.getElementById('allTxList').innerHTML = filtered.length
                ? filtered.map(txCardHtml).join('')
                : '<div class="card" style="text-align:center; color:var(--text-muted); font-size:13px;">Tidak ada transaksi yang cocok.</div>';
        }

        function setTxFilter(filter, btn) {
            activeTxFilter = filter;
            var pills = document.querySelectorAll('.filter-pill');
            for (var i = 0; i < pills.length; i++) pills[i].classList.remove('active');
            btn.classList.add('active');
            renderAllTx();
        }

        function setPeriod(period, btn) {
            var btns = document.querySelectorAll('.period-btn');
            for (var i = 0; i < btns.length; i++) btns[i].classList.remove('active');
            btn.classList.add('active');

            var d = reportData[period];
            document.getElementById('repProfit').textContent = d.profit;
            document.getElementById('repIn').textContent = d.inVal;
            document.getElementById('repOut').textContent = d.outVal;
        }

        function switchTab(name) {
            var panels = document.querySelectorAll('.tab-panel');
            for (var i = 0; i < panels.length; i++) panels[i].classList.remove('active');
            document.getElementById('tab-' + name).classList.add('active');

            var navs = document.querySelectorAll('.nav-btn');
            for (var j = 0; j < navs.length; j++) {
                navs[j].classList.toggle('active', navs[j].getAttribute('data-nav') === name);
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function openSheet() {
            document.getElementById('quickSheet').classList.add('open');
        }

        function closeSheet() {
            document.getElementById('quickSheet').classList.remove('open');
        }

        var toastTimer;
        function showToast(msg) {
            var el = document.getElementById('toast');
            el.textContent = msg;
            el.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () {
                el.classList.remove('show');
            }, 2200);
        }

        // Initial render
        setChartMode('jual');
        document.getElementById('homeTxList').innerHTML = transactions.slice(0, 2).map(txCardHtml).join('');
        renderAllTx();
    </script>
</body>
</html>
