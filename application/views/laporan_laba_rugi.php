<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title><?= htmlspecialchars($title ?? 'Laporan Laba Rugi | Chicken APP', ENT_QUOTES, 'UTF-8') ?></title>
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
            --surface-bg: #FAF7F5;
            --surface-card: #FFFFFF;
            --border-subtle: #EAE2DC;
            --text-primary: #1C1917;
            --text-secondary: #57534E;
            --text-muted: #8A817C;
            --emerald-bg: #ECFDF5;
            --emerald-text: #047857;
            --crimson-bg: #FEF2F2;
            --crimson-text: #B91C1C;
            --amber-bg: #FFFBEB;
            --amber-text: #B45309;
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
            padding-bottom: calc(32px + env(safe-area-inset-bottom, 0px));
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

        /* Header */
        .page-header {
            background: linear-gradient(155deg, #3D0A0D 0%, #6E1418 58%, #991B1B 100%);
            color: #FFFFFF;
            padding: calc(env(safe-area-inset-top, 0px) + 16px) 18px 22px;
        }

        .header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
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
        }

        .header-sub {
            margin: 2px 0 0;
            font-size: 12px;
            color: rgba(254, 243, 199, 0.85);
        }

        .speed-pill {
            padding: 5px 9px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(110, 231, 183, 0.35);
            color: #A7F3D0;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* Mode Tabs */
        .mode-bar {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
            background: rgba(0, 0, 0, 0.24);
            padding: 4px;
            border-radius: 14px;
            margin-top: 16px;
        }

        .mode-btn {
            border: none;
            background: transparent;
            color: rgba(255, 255, 255, 0.82);
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            padding: 9px 0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .mode-btn.active {
            background: #FFFFFF;
            color: var(--brand-primary);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.16);
        }

        /* Filter Row */
        .filter-row {
            display: flex;
            gap: 10px;
            margin-top: 12px;
        }

        .filter-select {
            flex: 1;
            height: 40px;
            padding: 0 12px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.14);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            outline: none;
        }

        .filter-select option {
            color: var(--text-primary);
            background: #FFFFFF;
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

        .summary-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .summary-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .margin-badge {
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .badge-profit { background: var(--emerald-bg); color: var(--emerald-text); }
        .badge-loss { background: var(--crimson-bg); color: var(--crimson-text); }

        .summary-amount {
            margin: 6px 0 0;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.025em;
            font-variant-numeric: tabular-nums;
        }

        .text-profit { color: var(--emerald-text); }
        .text-loss { color: var(--crimson-text); }

        .split-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #F2ECE6;
        }

        .split-box small {
            display: block;
            font-size: 11.5px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .split-box strong {
            display: block;
            font-size: 15px;
            font-weight: 800;
            margin-top: 3px;
            font-variant-numeric: tabular-nums;
        }

        .split-box span {
            display: block;
            font-size: 11.5px;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        /* Chart */
        .chart-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .chart-head h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 800;
        }

        .legend {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .legend i {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 3px;
            margin-right: 4px;
        }

        .bar-wrap {
            height: 126px;
            display: flex;
            align-items: flex-end;
            gap: 8px;
            overflow-x: auto;
            padding: 10px 2px 2px;
        }

        .bar-group {
            min-width: 44px;
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
        }

        .bar-pair {
            width: 100%;
            height: 82%;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 4px;
        }

        .bar-j, .bar-b {
            width: 12px;
            border-radius: 5px 5px 2px 2px;
            min-height: 4px;
            transition: height 0.25s ease;
        }

        .bar-j { background: linear-gradient(180deg, #10B981 0%, #047857 100%); }
        .bar-b { background: linear-gradient(180deg, #F59E0B 0%, #B45309 100%); }

        .bar-lbl {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            white-space: nowrap;
        }

        /* Breakdown Cards */
        .list-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 2px 2px -4px;
        }

        .list-head h3 {
            margin: 0;
            font-size: 14.5px;
            font-weight: 800;
        }

        .list-head span {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .row-stack {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .row-card {
            background: var(--surface-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 14px;
        }

        .row-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-bottom: 10px;
            border-bottom: 1px solid #F4EFEA;
        }

        .row-period {
            font-size: 14px;
            font-weight: 800;
        }

        .row-laba {
            font-size: 14.5px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .row-metrics {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding-top: 10px;
            font-size: 12px;
        }

        .row-metrics small {
            display: block;
            color: var(--text-muted);
            font-size: 11.5px;
        }

        .row-metrics strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-top: 2px;
            font-variant-numeric: tabular-nums;
        }

        .row-metrics em {
            display: block;
            font-style: normal;
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Footer Sync Utility */
        .sync-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #F4EFEA;
            font-size: 12px;
            color: var(--text-secondary);
        }

        .btn-sync {
            border: 1px solid var(--border-subtle);
            background: #FFFFFF;
            color: var(--brand-primary);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            padding: 7px 12px;
            border-radius: 10px;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-sync:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .hidden { display: none !important; }
    </style>
</head>
<body>
    <?php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    ?>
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
                        <h1 class="header-title">Laporan Laba Rugi</h1>
                        <p class="header-sub">Tabel Rekap Instan (Pre-Aggregated)</p>
                    </div>
                </div>
                <span id="speedBadge" class="speed-pill">Memuat...</span>
            </div>

            <!-- Mode Selector -->
            <div class="mode-bar">
                <button type="button" class="mode-btn active" data-mode="harian" onclick="setMode('harian')">Harian</button>
                <button type="button" class="mode-btn" data-mode="bulanan" onclick="setMode('bulanan')">Bulanan</button>
                <button type="button" class="mode-btn" data-mode="tahunan" onclick="setMode('tahunan')">Tahunan</button>
            </div>

            <!-- Period Filters -->
            <div id="filterRow" class="filter-row">
                <select id="filterBulan" class="filter-select" onchange="loadReport()">
                    <?php foreach ($namaBulan as $num => $lbl): ?>
                        <option value="<?= $num ?>" <?= $num === (int) $bulan_aktif ? 'selected' : '' ?>><?= $lbl ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="filterTahun" class="filter-select" onchange="loadReport()">
                    <?php foreach ($tahun_list as $th): ?>
                        <option value="<?= $th ?>" <?= $th === (int) $tahun_aktif ? 'selected' : '' ?>><?= $th ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </header>

        <div class="content">
            <!-- Summary Card -->
            <section class="card">
                <div class="summary-head">
                    <span id="summaryTitle" class="summary-label">Laba / Rugi Periode</span>
                    <span id="marginBadge" class="margin-badge badge-profit">Margin 0%</span>
                </div>
                <p id="labaTotal" class="summary-amount">Rp 0</p>

                <div class="split-grid">
                    <div class="split-box">
                        <small>Total Penjualan</small>
                        <strong id="jualTotal" style="color: var(--emerald-text);">Rp 0</strong>
                        <span id="jualVol">0 ekor · 0 kg</span>
                    </div>
                    <div class="split-box">
                        <small>Total Pembelian</small>
                        <strong id="beliTotal" style="color: var(--amber-text);">Rp 0</strong>
                        <span id="beliVol">0 ekor · 0 kg</span>
                    </div>
                </div>
            </section>

            <!-- Comparison Chart -->
            <section class="card">
                <div class="chart-head">
                    <h3 id="chartTitle">Perbandingan Jual vs Beli</h3>
                    <div class="legend">
                        <span><i style="background:#059669;"></i>Jual</span>
                        <span><i style="background:#D97706;"></i>Beli</span>
                    </div>
                </div>
                <div id="chartArea" class="bar-wrap"></div>
            </section>

            <!-- Breakdown List -->
            <div class="list-head">
                <h3 id="listTitle">Rincian Harian</h3>
                <span id="rowCount">0 periode</span>
            </div>
            <div id="rowsList" class="row-stack"></div>

            <!-- Manual Sync Utility -->
            <div class="sync-row">
                <span>Data otomatis ter-update saat transaksi disimpan.</span>
                <button type="button" id="btnSync" class="btn-sync" onclick="syncRekap()">Sinkronkan</button>
            </div>
        </div>
    </main>

    <input type="hidden" id="csrfToken" name="<?= htmlspecialchars($csrf_name, ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars($csrf_hash, ENT_QUOTES, 'UTF-8') ?>" />

    <script>
        var currentMode = 'harian';

        function formatRp(val) {
            var n = Math.round(Number(val) || 0);
            var sign = n < 0 ? '-Rp ' : 'Rp ';
            return sign + Math.abs(n).toLocaleString('id-ID');
        }

        function formatNum(val, dec) {
            return (Number(val) || 0).toLocaleString('id-ID', { maximumFractionDigits: dec || 2 });
        }

        function setMode(mode) {
            currentMode = mode;
            var btns = document.querySelectorAll('.mode-btn');
            for (var i = 0; i < btns.length; i++) {
                btns[i].classList.toggle('active', btns[i].getAttribute('data-mode') === mode);
            }

            var filterRow = document.getElementById('filterRow');
            var filterBulan = document.getElementById('filterBulan');

            if (mode === 'harian') {
                filterRow.classList.remove('hidden');
                filterBulan.classList.remove('hidden');
                document.getElementById('listTitle').textContent = 'Rincian Harian';
            } else if (mode === 'bulanan') {
                filterRow.classList.remove('hidden');
                filterBulan.classList.add('hidden');
                document.getElementById('listTitle').textContent = 'Rincian Bulanan';
            } else {
                filterRow.classList.add('hidden');
                document.getElementById('listTitle').textContent = 'Rincian Tahunan';
            }

            loadReport();
        }

        function loadReport() {
            var tahun = document.getElementById('filterTahun').value;
            var bulan = document.getElementById('filterBulan').value;
            var url = '<?= site_url('laporanlabarugi/data') ?>?mode=' + encodeURIComponent(currentMode) +
                '&tahun=' + encodeURIComponent(tahun) +
                '&bulan=' + encodeURIComponent(bulan);

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.redirect) {
                        window.location.href = res.redirect;
                        return;
                    }
                    if (!res.success) return;

                    document.getElementById('speedBadge').textContent = (res.elapsed_ms || 0) + ' ms';

                    var s = res.summary;
                    var labaEl = document.getElementById('labaTotal');
                    labaEl.textContent = formatRp(s.laba_rugi);
                    labaEl.className = 'summary-amount ' + (s.laba_rugi >= 0 ? 'text-profit' : 'text-loss');

                    var marginEl = document.getElementById('marginBadge');
                    marginEl.textContent = 'Margin ' + s.margin_persen + '%';
                    marginEl.className = 'margin-badge ' + (s.laba_rugi >= 0 ? 'badge-profit' : 'badge-loss');

                    document.getElementById('jualTotal').textContent = formatRp(s.total_penjualan);
                    document.getElementById('jualVol').textContent =
                        formatNum(s.ekor_jual, 0) + ' ekor · ' + formatNum(s.kg_jual, 2) + ' kg (' + s.jml_tx_jual + ' tx)';

                    document.getElementById('beliTotal').textContent = formatRp(s.total_pembelian);
                    document.getElementById('beliVol').textContent =
                        formatNum(s.ekor_beli, 0) + ' ekor · ' + formatNum(s.kg_beli, 2) + ' kg (' + s.jml_tx_beli + ' tx)';

                    renderChart(res.rows);
                    renderRows(res.rows);
                });
        }

        function renderChart(rows) {
            var area = document.getElementById('chartArea');
            if (!rows || rows.length === 0) {
                area.innerHTML = '<div style="width:100%; text-align:center; color:var(--text-muted); font-size:12.5px; align-self:center;">Belum ada data pada periode ini.</div>';
                return;
            }

            var ordered = rows.slice().reverse();
            var maxVal = 1;
            for (var i = 0; i < ordered.length; i++) {
                maxVal = Math.max(maxVal, ordered[i].total_penjualan, ordered[i].total_pembelian);
            }

            area.innerHTML = ordered.map(function (r) {
                var hJ = Math.round((r.total_penjualan / maxVal) * 100);
                var hB = Math.round((r.total_pembelian / maxVal) * 100);
                return '<div class="bar-group">' +
                    '<div class="bar-pair">' +
                        '<div class="bar-j" style="height:' + Math.max(hJ, r.total_penjualan > 0 ? 8 : 3) + '%;" title="Jual: ' + formatRp(r.total_penjualan) + '"></div>' +
                        '<div class="bar-b" style="height:' + Math.max(hB, r.total_pembelian > 0 ? 8 : 3) + '%;" title="Beli: ' + formatRp(r.total_pembelian) + '"></div>' +
                    '</div>' +
                    '<span class="bar-lbl">' + r.label + '</span>' +
                '</div>';
            }).join('');
        }

        function renderRows(rows) {
            var list = document.getElementById('rowsList');
            document.getElementById('rowCount').textContent = (rows ? rows.length : 0) + ' periode';

            if (!rows || rows.length === 0) {
                list.innerHTML = '<div class="card" style="text-align:center; color:var(--text-muted); font-size:13px;">Belum ada catatan laba rugi untuk periode ini.</div>';
                return;
            }

            list.innerHTML = rows.map(function (r) {
                var cls = r.laba_rugi >= 0 ? 'text-profit' : 'text-loss';
                return '<div class="row-card">' +
                    '<div class="row-top">' +
                        '<span class="row-period">' + r.full_label + '</span>' +
                        '<span class="row-laba ' + cls + '">' + formatRp(r.laba_rugi) + '</span>' +
                    '</div>' +
                    '<div class="row-metrics">' +
                        '<div>' +
                            '<small>Penjualan</small>' +
                            '<strong style="color:var(--emerald-text);">' + formatRp(r.total_penjualan) + '</strong>' +
                            '<em>' + formatNum(r.ekor_jual, 0) + ' ekor · ' + formatNum(r.kg_jual, 2) + ' kg (' + r.jml_tx_jual + ' tx)</em>' +
                        '</div>' +
                        '<div>' +
                            '<small>Pembelian</small>' +
                            '<strong style="color:var(--amber-text);">' + formatRp(r.total_pembelian) + '</strong>' +
                            '<em>' + formatNum(r.ekor_beli, 0) + ' ekor · ' + formatNum(r.kg_beli, 2) + ' kg (' + r.jml_tx_beli + ' tx)</em>' +
                        '</div>' +
                    '</div>' +
                '</div>';
            }).join('');
        }

        function syncRekap() {
            var btn = document.getElementById('btnSync');
            var csrf = document.getElementById('csrfToken');
            var fd = new FormData();
            fd.append(csrf.name, csrf.value);

            btn.disabled = true;
            btn.textContent = 'Menyinkronkan...';

            fetch('<?= site_url('laporanlabarugi/sinkron') ?>', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.csrf_name && res.csrf_hash) {
                    csrf.name = res.csrf_name;
                    csrf.value = res.csrf_hash;
                }
                if (res.success) {
                    loadReport();
                }
            })
            .finally(function () {
                btn.disabled = false;
                btn.textContent = 'Sinkronkan';
            });
        }

        // Initial load
        loadReport();
    </script>
</body>
</html>
