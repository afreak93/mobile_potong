<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title><?= htmlspecialchars($title ?? 'Beli Ayam Hidup | Chicken APP', ENT_QUOTES, 'UTF-8') ?></title>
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
            --surface-input: #F9F7F5;
            --border-subtle: #EAE2DC;
            --text-primary: #1C1917;
            --text-secondary: #57534E;
            --text-muted: #8A817C;
            --emerald-bg: #ECFDF5;
            --emerald-text: #047857;
            --amber-bg: #FFFBEB;
            --amber-text: #B45309;
            --crimson-bg: #FEF2F2;
            --crimson-text: #B91C1C;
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

        .app-shell {
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
            background: var(--surface-bg);
            position: relative;
            padding-bottom: calc(104px + env(safe-area-inset-bottom, 0px));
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

        /* Sticky Header */
        .page-header {
            background: linear-gradient(155deg, #3D0A0D 0%, #6E1418 58%, #991B1B 100%);
            color: #FFFFFF;
            padding: calc(env(safe-area-inset-top, 0px) + 16px) 18px 22px;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .back-btn {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            flex-shrink: 0;
        }

        .header-title {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.01em;
        }

        .header-sub {
            margin: 2px 0 0;
            font-size: 12px;
            color: rgba(254, 243, 199, 0.85);
        }

        .nota-pill {
            padding: 5px 10px;
            border-radius: 10px;
            background: rgba(254, 243, 199, 0.16);
            border: 1px solid rgba(254, 243, 199, 0.3);
            color: #FDE68A;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* Content */
        .content {
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .card {
            background: var(--surface-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 16px;
            box-shadow: 0 4px 16px rgba(74, 13, 16, 0.035);
        }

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
            font-weight: 800;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .step-dot {
            width: 22px;
            height: 22px;
            border-radius: 7px;
            background: var(--crimson-bg);
            color: var(--crimson-text);
            font-size: 11.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Form Fields */
        .field {
            margin-bottom: 13px;
        }

        .field:last-child {
            margin-bottom: 0;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .input, .select {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border-radius: 13px;
            border: 1.5px solid var(--border-subtle);
            background: var(--surface-input);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            outline: none;
            transition: border-color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
        }

        @media (max-width: 519px) {
            .input, .select {
                font-size: 16px;
            }
        }

        .input:focus, .select:focus {
            background: #FFFFFF;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(127, 29, 29, 0.1);
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        /* Mode Toggle (Pemasok / Cara Bayar) */
        .seg-control {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            background: #F4EFEA;
            padding: 4px;
            border-radius: 13px;
            margin-bottom: 13px;
        }

        .seg-btn {
            border: none;
            background: transparent;
            color: var(--text-secondary);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            padding: 9px 8px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .seg-btn.active {
            background: var(--brand-primary);
            color: #FFFFFF;
            box-shadow: 0 3px 10px rgba(127, 29, 29, 0.22);
        }

        .seg-btn.active-amber {
            background: var(--brand-accent);
            color: #FFFFFF;
            box-shadow: 0 3px 10px rgba(217, 119, 6, 0.25);
        }

        /* Item Row Card */
        .item-box {
            border: 1.5px solid #EFE7E1;
            border-radius: 16px;
            padding: 13px;
            background: #FFFCFA;
            margin-bottom: 12px;
        }

        .item-box:last-of-type {
            margin-bottom: 0;
        }

        .item-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
        }

        .jenis-group {
            display: inline-flex;
            background: #F2ECE6;
            padding: 3px;
            border-radius: 10px;
        }

        .jenis-btn {
            border: none;
            background: transparent;
            color: var(--text-secondary);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        .jenis-btn.active {
            background: #FFFFFF;
            color: var(--brand-primary);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .btn-remove {
            border: none;
            background: var(--crimson-bg);
            color: var(--crimson-text);
            font-family: inherit;
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 8px;
            cursor: pointer;
        }

        .item-summary {
            margin-top: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            background: linear-gradient(135deg, #FFFBF5 0%, #FEF5E7 100%);
            border: 1px solid #F3E2C7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
        }

        .item-summary span {
            color: var(--text-secondary);
            font-weight: 600;
        }

        .item-summary strong {
            color: var(--brand-primary);
            font-size: 13.5px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .btn-add-item {
            width: 100%;
            margin-top: 12px;
            height: 44px;
            border-radius: 13px;
            border: 1.5px dashed #D6C9BF;
            background: #FFFFFF;
            color: var(--brand-primary);
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }

        .btn-add-item:active {
            background: var(--crimson-bg);
        }

        .sisa-box {
            margin-top: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            background: var(--amber-bg);
            border: 1px solid #FDE68A;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--amber-text);
        }

        /* Sticky Save Bar */
        .sticky-bar {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid #E9E0D8;
            padding: 12px 16px calc(14px + env(safe-area-inset-bottom, 0px));
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            z-index: 40;
            box-shadow: 0 -8px 24px rgba(74, 13, 16, 0.08);
        }

        @media (min-width: 520px) {
            .sticky-bar {
                bottom: 18px;
                border-bottom-left-radius: 32px;
                border-bottom-right-radius: 32px;
            }
        }

        .total-info small {
            display: block;
            font-size: 11.5px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .total-info strong {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--text-primary);
            font-variant-numeric: tabular-nums;
            line-height: 1.2;
        }

        .btn-save {
            flex: 1;
            max-width: 215px;
            height: 50px;
            border: none;
            border-radius: 15px;
            background: linear-gradient(135deg, #991B1B 0%, #6E1418 100%);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 10px 22px -6px rgba(127, 29, 29, 0.45);
            transition: transform 0.15s ease, opacity 0.2s ease;
        }

        .btn-save:active {
            transform: scale(0.98);
        }

        .btn-save:disabled {
            opacity: 0.72;
            cursor: not-allowed;
        }

        .spinner {
            width: 17px;
            height: 17px;
            border: 2.5px solid rgba(255, 255, 255, 0.35);
            border-top-color: #FFFFFF;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: inline-block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* History List */
        .tx-stack {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .tx-card {
            background: var(--surface-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            padding: 13px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .tx-left {
            min-width: 0;
        }

        .tx-nota {
            font-size: 11px;
            font-weight: 700;
            color: var(--brand-accent);
        }

        .tx-name {
            margin: 2px 0 0;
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

        .badge {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-tunai { background: var(--emerald-bg); color: var(--emerald-text); }
        .badge-hutang { background: var(--amber-bg); color: var(--amber-text); }

        .hidden { display: none !important; }

        /* Alert Banner */
        .alert-toast {
            position: fixed;
            top: calc(env(safe-area-inset-top, 0px) + 14px);
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 32px);
            max-width: 440px;
            padding: 13px 16px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 700;
            color: #FFFFFF;
            z-index: 90;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.22);
            display: none;
        }

        .alert-toast.show { display: block; }
        .alert-toast.ok { background: #065F46; }
        .alert-toast.err { background: #991B1B; }
    </style>
</head>
<body>
    <?php $hasPemasok = !empty($pemasok_list); ?>
    <main class="app-shell">
        <header class="page-header">
            <div class="header-row">
                <div class="header-left">
                    <a href="<?= site_url('dashboard') ?>" class="back-btn" aria-label="Kembali ke Dashboard">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="header-title">Beli Ayam Hidup</h1>
                        <p class="header-sub">Input DO, timbang masuk &amp; simpan</p>
                    </div>
                </div>
                <span id="notaBadge" class="nota-pill"><?= htmlspecialchars($nomor_nota, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </header>

        <form id="formBeliAyam" class="content" autocomplete="off" novalidate>
            <input type="hidden" id="csrfToken" name="<?= htmlspecialchars($csrf_name, ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars($csrf_hash, ENT_QUOTES, 'UTF-8') ?>" />
            <input type="hidden" id="modePemasok" name="mode_pemasok" value="<?= $hasPemasok ? 'existing' : 'new' ?>" />
            <input type="hidden" id="caraBayar" name="cara_bayar" value="TUNAI" />

            <!-- STEP 1: INFO TRANSAKSI & PEMASOK -->
            <section class="card">
                <div class="card-head">
                    <h2 class="card-title"><span class="step-dot">1</span> Pemasok &amp; Nota</h2>
                </div>

                <div class="grid-2 field">
                    <div>
                        <label for="nomor_nota">Nomor Nota</label>
                        <input id="nomor_nota" name="nomor_nota" type="text" class="input" value="<?= htmlspecialchars($nomor_nota, ENT_QUOTES, 'UTF-8') ?>" required />
                    </div>
                    <div>
                        <label for="tanggal">Tanggal &amp; Jam</label>
                        <input id="tanggal" name="tanggal" type="datetime-local" class="input" value="<?= date('Y-m-d\TH:i') ?>" required />
                    </div>
                </div>

                <div class="seg-control">
                    <button type="button" id="btnPemasokAda" class="seg-btn <?= $hasPemasok ? 'active' : '' ?>" onclick="setPemasokMode('existing')">Pilih Pemasok</button>
                    <button type="button" id="btnPemasokBaru" class="seg-btn <?= !$hasPemasok ? 'active' : '' ?>" onclick="setPemasokMode('new')">+ Pemasok Baru</button>
                </div>

                <div id="wrapPemasokAda" class="field <?= !$hasPemasok ? 'hidden' : '' ?>">
                    <label for="mitra_id">Nama Pemasok / Kandang</label>
                    <select id="mitra_id" name="mitra_id" class="select">
                        <option value="">-- Pilih Pemasok --</option>
                        <?php foreach ($pemasok_list as $p): ?>
                            <option value="<?= (int) $p->id ?>">
                                <?= htmlspecialchars($p->nama, ENT_QUOTES, 'UTF-8') ?><?= !empty($p->telepon) ? ' (' . htmlspecialchars($p->telepon, ENT_QUOTES, 'UTF-8') . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="wrapPemasokBaru" class="<?= $hasPemasok ? 'hidden' : '' ?>">
                    <div class="field">
                        <label for="pemasok_baru_nama">Nama Pemasok / Kandang Baru</label>
                        <input id="pemasok_baru_nama" name="pemasok_baru_nama" type="text" class="input" placeholder="Contoh: Kandang Mitra Jaya" />
                    </div>
                    <div class="field">
                        <label for="pemasok_baru_telepon">No. HP / WhatsApp (Opsional)</label>
                        <input id="pemasok_baru_telepon" name="pemasok_baru_telepon" type="tel" class="input" placeholder="08xxxxxxxxxx" />
                    </div>
                </div>
            </section>

            <!-- STEP 2: DETAIL TIMBANGAN AYAM HIDUP -->
            <section class="card">
                <div class="card-head">
                    <h2 class="card-title"><span class="step-dot">2</span> Detail Ayam Hidup</h2>
                    <span id="summaryEkorKg" style="font-size:12px; font-weight:700; color:var(--brand-accent);">0 ekor · 0 kg</span>
                </div>

                <div id="itemsContainer"></div>

                <button type="button" class="btn-add-item" onclick="addItemRow('AFKIR')">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Baris Ayam (Normal / Afkir)
                </button>
            </section>

            <!-- STEP 3: PEMBAYARAN & CATATAN -->
            <section class="card">
                <div class="card-head">
                    <h2 class="card-title"><span class="step-dot">3</span> Pembayaran</h2>
                </div>

                <div class="seg-control">
                    <button type="button" id="btnBayarTunai" class="seg-btn active" onclick="setCaraBayar('TUNAI')">Tunai (Lunas)</button>
                    <button type="button" id="btnBayarHutang" class="seg-btn" onclick="setCaraBayar('HUTANG')">Hutang / Tempo</button>
                </div>

                <div id="wrapHutang" class="hidden">
                    <div class="grid-2 field">
                        <div>
                            <label for="jatuh_tempo">Jatuh Tempo</label>
                            <input id="jatuh_tempo" name="jatuh_tempo" type="date" class="input" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" />
                        </div>
                        <div>
                            <label for="nominal_dp">Uang Muka / DP (Rp)</label>
                            <input id="nominal_dp" name="nominal_dp" type="number" inputmode="numeric" min="0" class="input" placeholder="0" oninput="recalcAll()" />
                        </div>
                    </div>
                    <div class="sisa-box">
                        <span>Sisa Hutang ke Pemasok</span>
                        <span id="sisaHutangLabel">Rp 0</span>
                    </div>
                </div>

                <div class="field" style="margin-top: 12px;">
                    <label for="catatan">Catatan (Opsional)</label>
                    <input id="catatan" name="catatan" type="text" class="input" placeholder="No. mobil, sopir, atau keterangan kandang..." />
                </div>
            </section>

            <!-- RIWAYAT PEMBELIAN TERBARU -->
            <section>
                <div style="display:flex; align-items:center; justify-content:space-between; margin: 4px 2px 10px;">
                    <h2 style="margin:0; font-size:14.5px; font-weight:800;">Riwayat Pembelian Terbaru</h2>
                    <span id="countRiwayat" style="font-size:12px; font-weight:700; color:var(--text-muted);"><?= count($recent_pembelian) ?> transaksi</span>
                </div>

                <div id="riwayatList" class="tx-stack">
                    <?php if (empty($recent_pembelian)): ?>
                        <div id="emptyRiwayat" class="card" style="text-align:center; padding:22px 16px; color:var(--text-muted); font-size:13px;">
                            Belum ada transaksi pembelian ayam hidup. Silakan isi form di atas lalu tekan <strong>Simpan Transaksi</strong>.
                        </div>
                    <?php else: ?>
                        <?php foreach ($recent_pembelian as $r): ?>
                            <div class="tx-card">
                                <div class="tx-left">
                                    <div class="tx-nota"><?= htmlspecialchars($r->nomor_nota, ENT_QUOTES, 'UTF-8') ?> · <?= date('d M H:i', strtotime($r->tanggal)) ?></div>
                                    <p class="tx-name"><?= htmlspecialchars($r->nama_pemasok, ENT_QUOTES, 'UTF-8') ?></p>
                                    <p class="tx-meta"><?= number_format((float) $r->total_ekor, 0, ',', '.') ?> ekor · <?= rtrim(rtrim(number_format((float) $r->total_kg, 2, ',', '.'), '0'), ',') ?> kg</p>
                                </div>
                                <div class="tx-right">
                                    <p class="tx-amount">Rp <?= number_format((float) $r->total_nominal, 0, ',', '.') ?></p>
                                    <span class="badge <?= $r->cara_bayar === 'TUNAI' ? 'badge-tunai' : 'badge-hutang' ?>">
                                        <?= $r->cara_bayar === 'TUNAI' ? 'Tunai' : 'Hutang' ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </form>

        <!-- STICKY BOTTOM SAVE BAR -->
        <div class="sticky-bar">
            <div class="total-info">
                <small>Total Pembelian</small>
                <strong id="grandTotalLabel">Rp 0</strong>
            </div>
            <button type="button" id="btnSimpan" class="btn-save" onclick="submitPembelian()">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Simpan Transaksi</span>
            </button>
        </div>
    </main>

    <div id="alertToast" class="alert-toast" role="alert"></div>

    <script>
        var grandTotal = 0;

        function formatRp(num) {
            return 'Rp ' + Math.round(num || 0).toLocaleString('id-ID');
        }

        function formatNum(num, maxDec) {
            return (Number(num) || 0).toLocaleString('id-ID', { maximumFractionDigits: maxDec || 2 });
        }

        function setPemasokMode(mode) {
            document.getElementById('modePemasok').value = mode;
            document.getElementById('btnPemasokAda').classList.toggle('active', mode === 'existing');
            document.getElementById('btnPemasokBaru').classList.toggle('active', mode === 'new');
            document.getElementById('wrapPemasokAda').classList.toggle('hidden', mode !== 'existing');
            document.getElementById('wrapPemasokBaru').classList.toggle('hidden', mode !== 'new');
        }

        function setCaraBayar(mode) {
            document.getElementById('caraBayar').value = mode;
            document.getElementById('btnBayarTunai').className = 'seg-btn' + (mode === 'TUNAI' ? ' active' : '');
            document.getElementById('btnBayarHutang').className = 'seg-btn' + (mode === 'HUTANG' ? ' active-amber' : '');
            document.getElementById('wrapHutang').classList.toggle('hidden', mode !== 'HUTANG');
            recalcAll();
        }

        function setRowJenis(btn, val) {
            var box = btn.closest('.item-box');
            box.querySelector('input[name="jenis_ayam[]"]').value = val;
            var btns = box.querySelectorAll('.jenis-btn');
            for (var i = 0; i < btns.length; i++) {
                btns[i].classList.toggle('active', btns[i] === btn);
            }
        }

        function addItemRow(defaultJenis) {
            var container = document.getElementById('itemsContainer');
            var jenis = defaultJenis || 'NORMAL';
            var canRemove = container.children.length > 0;

            var div = document.createElement('div');
            div.className = 'item-box';
            div.innerHTML =
                '<div class="item-top">' +
                    '<input type="hidden" name="jenis_ayam[]" value="' + jenis + '" />' +
                    '<div class="jenis-group">' +
                        '<button type="button" class="jenis-btn ' + (jenis === 'NORMAL' ? 'active' : '') + '" onclick="setRowJenis(this, \'NORMAL\')">NORMAL</button>' +
                        '<button type="button" class="jenis-btn ' + (jenis === 'AFKIR' ? 'active' : '') + '" onclick="setRowJenis(this, \'AFKIR\')">AFKIR</button>' +
                    '</div>' +
                    (canRemove ? '<button type="button" class="btn-remove" onclick="removeItemRow(this)">Hapus</button>' : '<span style="font-size:11.5px; font-weight:700; color:var(--text-muted);">Utama</span>') +
                '</div>' +
                '<div class="grid-2 field">' +
                    '<div>' +
                        '<label>Jumlah Ekor</label>' +
                        '<input type="number" name="ekor_bruto[]" inputmode="numeric" min="1" class="input" placeholder="Contoh: 250" oninput="recalcAll()" required />' +
                    '</div>' +
                    '<div>' +
                        '<label>Berat (Kg)</label>' +
                        '<input type="number" name="kg_bruto[]" inputmode="decimal" step="0.01" min="0.01" class="input" placeholder="Contoh: 450.5" oninput="recalcAll()" required />' +
                    '</div>' +
                '</div>' +
                '<div class="field">' +
                    '<label>Harga Beli per Kg (Rp)</label>' +
                    '<input type="number" name="harga_per_kg[]" inputmode="numeric" min="1" class="input" placeholder="Contoh: 21500" oninput="recalcAll()" required />' +
                '</div>' +
                '<div class="item-summary">' +
                    '<span class="row-neto">0 ekor · 0 kg</span>' +
                    '<strong class="row-subtotal">Rp 0</strong>' +
                '</div>';

            container.appendChild(div);
            recalcAll();
        }

        function removeItemRow(btn) {
            btn.closest('.item-box').remove();
            recalcAll();
        }

        function recalcAll() {
            var rows = document.querySelectorAll('#itemsContainer .item-box');
            var totalEkor = 0;
            var totalKg = 0;
            grandTotal = 0;

            for (var i = 0; i < rows.length; i++) {
                var r = rows[i];
                var eb = parseInt(r.querySelector('input[name="ekor_bruto[]"]').value, 10) || 0;
                var kb = parseFloat(r.querySelector('input[name="kg_bruto[]"]').value) || 0;
                var h  = parseInt(r.querySelector('input[name="harga_per_kg[]"]').value, 10) || 0;

                var sub = Math.round(kb * h);
                var avg = eb > 0 ? (kb / eb) : 0;

                totalEkor += eb;
                totalKg += kb;
                grandTotal += sub;

                r.querySelector('.row-neto').textContent =
                    formatNum(eb, 0) + ' ekor · ' + formatNum(kb, 2) + ' kg' +
                    (avg > 0 ? ' (' + formatNum(avg, 2) + ' kg/ekor)' : '');
                r.querySelector('.row-subtotal').textContent = formatRp(sub);
            }

            document.getElementById('summaryEkorKg').textContent =
                formatNum(totalEkor, 0) + ' ekor · ' + formatNum(totalKg, 2) + ' kg';
            document.getElementById('grandTotalLabel').textContent = formatRp(grandTotal);

            var dp = parseInt(document.getElementById('nominal_dp').value, 10) || 0;
            var sisa = Math.max(grandTotal - dp, 0);
            document.getElementById('sisaHutangLabel').textContent = formatRp(sisa);
        }

        var toastTimer;
        function showToast(msg, isError) {
            var el = document.getElementById('alertToast');
            el.textContent = msg;
            el.className = 'alert-toast show ' + (isError ? 'err' : 'ok');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () {
                el.classList.remove('show');
            }, 3400);
        }

        function prependRiwayat(tx) {
            var emptyEl = document.getElementById('emptyRiwayat');
            if (emptyEl) emptyEl.remove();

            var list = document.getElementById('riwayatList');
            var card = document.createElement('div');
            card.className = 'tx-card';
            var isTunai = tx.cara_bayar === 'TUNAI';

            card.innerHTML =
                '<div class="tx-left">' +
                    '<div class="tx-nota">' + tx.nomor_nota + ' · Baru saja</div>' +
                    '<p class="tx-name">' + tx.nama_pemasok + '</p>' +
                    '<p class="tx-meta">' + formatNum(tx.total_ekor, 0) + ' ekor · ' + formatNum(tx.total_kg, 2) + ' kg</p>' +
                '</div>' +
                '<div class="tx-right">' +
                    '<p class="tx-amount">' + formatRp(tx.total_nominal) + '</p>' +
                    '<span class="badge ' + (isTunai ? 'badge-tunai' : 'badge-hutang') + '">' + (isTunai ? 'Tunai' : 'Hutang') + '</span>' +
                '</div>';

            list.insertBefore(card, list.firstChild);

            var count = list.querySelectorAll('.tx-card').length;
            document.getElementById('countRiwayat').textContent = count + ' transaksi';

            // Add newly created pemasok to dropdown so it can be reused immediately
            var select = document.getElementById('mitra_id');
            var exists = false;
            for (var i = 0; i < select.options.length; i++) {
                if (parseInt(select.options[i].value, 10) === parseInt(tx.mitra_id, 10)) {
                    exists = true;
                    break;
                }
            }
            if (!exists && tx.mitra_id) {
                var opt = document.createElement('option');
                opt.value = tx.mitra_id;
                opt.textContent = tx.nama_pemasok;
                select.appendChild(opt);
                select.value = tx.mitra_id;
            }
        }

        function submitPembelian() {
            var btn = document.getElementById('btnSimpan');
            var form = document.getElementById('formBeliAyam');
            var formData = new FormData(form);

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span><span>Menyimpan...</span>';

            fetch('<?= site_url('beliayam/simpan') ?>', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.csrf_name && res.csrf_hash) {
                    var csrfInput = document.getElementById('csrfToken');
                    csrfInput.name = res.csrf_name;
                    csrfInput.value = res.csrf_hash;
                }

                if (res.redirect) {
                    window.location.href = res.redirect;
                    return;
                }

                if (res.success) {
                    showToast(res.message || 'Transaksi berhasil disimpan!', false);
                    if (res.transaksi) {
                        prependRiwayat(res.transaksi);
                    }
                    // Reset form for next transaction
                    if (res.next_nota) {
                        document.getElementById('nomor_nota').value = res.next_nota;
                        document.getElementById('notaBadge').textContent = res.next_nota;
                    }
                    document.getElementById('pemasok_baru_nama').value = '';
                    document.getElementById('pemasok_baru_telepon').value = '';
                    document.getElementById('nominal_dp').value = '';
                    document.getElementById('catatan').value = '';
                    document.getElementById('itemsContainer').innerHTML = '';
                    addItemRow('NORMAL');
                    setPemasokMode('existing');
                } else {
                    showToast(res.message || 'Periksa kembali isian form.', true);
                }
            })
            .catch(function () {
                showToast('Terjadi kesalahan koneksi ke server.', true);
            })
            .finally(function () {
                btn.disabled = false;
                btn.innerHTML = '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg><span>Simpan Transaksi</span>';
            });
        }

        // Initialize 1 default NORMAL row
        addItemRow('NORMAL');
    </script>
</body>
</html>
