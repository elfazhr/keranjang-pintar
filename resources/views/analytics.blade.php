<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Dashboard pengeluaran KeranjangPintar — lihat dan bandingkan total belanja bulanan dari Google Spreadsheet.">
    <title>KeranjangPintar — Dashboard Pengeluaran</title>

    <script>
        window.AppConfig = {
            hasEnvScriptUrl: {{ (config('services.google.apps_script_url') ?: env('GOOGLE_APP_SCRIPT_URL') ?: env('GOOGLE_APP_SCRIPT_KEY')) ? 'true' : 'false' }}
        };
    </script>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <!-- Canvas Confetti -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        :root {
            --c-purp:  #C5ADED;
            --c-pink1: #F8ABEB;
            --c-pink2: #FFC8DD;
            --c-blue1: #BCE0FF;
            --c-blue2: #A2D2FF;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #fdfbfd;
            color: #2c2c2c;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── AURORA BACKGROUND ── */
        .aurora-bg {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: -1;
            overflow: hidden;
            background: #fdfbfd;
        }
        .blob {
            position: absolute;
            filter: blur(90px);
            opacity: 0.6;
            border-radius: 50%;
            animation: float 10s infinite alternate ease-in-out;
        }
        .blob-1 { top: -10%; left: -10%; width: 50vw; height: 50vw; background: var(--c-purp); }
        .blob-2 { bottom: -20%; right: -10%; width: 60vw; height: 60vw; background: var(--c-pink1); animation-delay: -3s; }
        .blob-3 { top: 40%; left: 40%; width: 40vw; height: 40vw; background: var(--c-blue1); animation-delay: -6s; }
        @keyframes float {
            0%   { transform: translate(0,0) scale(1); }
            100% { transform: translate(30px,-50px) scale(1.1); }
        }

        /* ── GLASSMORPHISM ── */
        .glass-panel {
            background: rgba(255,255,255,0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.8);
            box-shadow: 0 10px 40px rgba(197,173,237,0.15);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .glass-panel:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 50px rgba(197,173,237,0.25);
        }

        /* ── NAV ── */
        .glass-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 32px;
            background: rgba(255,255,255,0.4);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.6);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-icon {
            width: 45px; height: 45px; border-radius: 16px;
            background: linear-gradient(135deg, var(--c-purp), var(--c-pink1));
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.2rem; font-weight: 800;
            box-shadow: 0 4px 15px rgba(197,173,237,0.4);
        }
        .brand-name { font-size: 1.6rem; font-weight: 800; color: #4a4a4a; letter-spacing: -0.5px; }
        .brand-name span { color: var(--c-purp); }
        .brand-sub { font-size: 0.72rem; color: #9090b0; font-weight: 600; }

        .glass-btn {
            background: rgba(255,255,255,0.5);
            border: 1px solid rgba(255,255,255,0.8);
            padding: 10px 20px;
            border-radius: 14px;
            color: #4a4a4a;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }
        .glass-btn:hover {
            background: rgba(255,255,255,0.9);
            box-shadow: 0 4px 15px rgba(197,173,237,0.3);
            transform: translateY(-2px);
        }
        .action-btn {
            background: linear-gradient(135deg, var(--c-purp), var(--c-blue2));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 14px;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(197,173,237,0.35);
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(197,173,237,0.5);
        }
        .action-btn.pink {
            background: linear-gradient(135deg, var(--c-pink1), var(--c-purp));
        }
        .action-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* ── MAIN LAYOUT ── */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 24px 60px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* ── STAT CARDS ── */
        .stat-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px;
        }
        .stat-label {
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #9090b0;
            margin-bottom: 6px;
        }
        .stat-value {
            font-size: 1.9rem;
            font-weight: 800;
            color: #3a3a5c;
            letter-spacing: -1px;
            line-height: 1;
        }
        .stat-sub {
            font-size: 0.78rem;
            color: #a0a0c0;
            font-weight: 600;
            margin-top: 6px;
        }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; color: white;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            flex-shrink: 0;
        }

        /* ── SECTION HEADING ── */
        .section-heading {
            font-size: 1.05rem;
            font-weight: 800;
            color: #3a3a5c;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 0;
        }
        .section-heading .icon-badge {
            width: 34px; height: 34px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem; color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            flex-shrink: 0;
        }

        /* ── INPUT ── */
        .modern-input {
            width: 100%;
            padding: 12px 16px;
            border-radius: 14px;
            border: 1.5px solid rgba(197,173,237,0.3);
            background: rgba(255,255,255,0.6);
            font-family: 'Outfit', monospace;
            font-size: 0.85rem;
            color: #4a4a4a;
            font-weight: 600;
            outline: none;
            transition: all 0.3s;
        }
        .modern-input:focus {
            border-color: var(--c-purp);
            background: rgba(255,255,255,0.95);
            box-shadow: 0 0 0 3px rgba(197,173,237,0.2);
        }
        .modern-input::placeholder {
            color: #b0a0c0;
            font-weight: 500;
        }

        /* ── FETCH BUTTON ── */
        .fetch-btn {
            background: linear-gradient(135deg, var(--c-pink1), var(--c-purp));
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 14px;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.9rem;
            width: 100%;
            box-shadow: 0 6px 16px rgba(248,171,235,0.35);
            transition: all 0.3s;
        }
        .fetch-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(248,171,235,0.5);
        }
        .fetch-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        /* ── CHART CARD ── */
        .chart-container {
            position: relative;
            min-height: 260px;
            margin-top: 16px;
        }

        /* ── ACCORDION ── */
        .month-accordion {
            border-radius: 18px;
            border: 1px solid rgba(197,173,237,0.2);
            background: rgba(255,255,255,0.5);
            overflow: hidden;
            margin-bottom: 10px;
            transition: all 0.3s;
        }
        .month-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            cursor: pointer;
            font-weight: 700;
            color: #3a3a5c;
            transition: background 0.2s;
        }
        .month-header:hover { background: rgba(197,173,237,0.1); }
        .month-body {
            padding: 0 18px 16px;
            display: none;
        }
        .month-body.open { display: block; }

        /* ── TABLE ── */
        .data-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
        .data-table th {
            text-align: left;
            padding: 0 14px 6px;
            font-size: 0.72rem;
            font-weight: 800;
            color: #a0a0c0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .data-table td {
            padding: 12px 14px;
            background: rgba(255,255,255,0.7);
            font-size: 0.85rem;
            font-weight: 600;
            color: #4a4a6a;
        }
        .data-table tr td:first-child { border-radius: 12px 0 0 12px; }
        .data-table tr td:last-child  { border-radius: 0 12px 12px 0; }

        /* ── MODAL ── */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(30,20,50,0.55);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 200;
            padding: 20px;
        }
        .modal-panel {
            width: 100%;
            max-width: 640px;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(24px);
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,0.95);
            box-shadow: 0 32px 64px rgba(197,173,237,0.25), 0 8px 24px rgba(0,0,0,0.12);
            overflow: hidden;
            transform: scale(0.93) translateY(16px);
            opacity: 0;
            transition: transform 0.28s cubic-bezier(0.34,1.56,0.64,1), opacity 0.22s ease;
        }
        .modal-header {
            flex-shrink: 0;
            padding: 22px 26px 18px;
            background: linear-gradient(135deg, rgba(197,173,237,0.18), rgba(162,210,255,0.18));
            border-bottom: 1px solid rgba(197,173,237,0.25);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 22px 26px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            scrollbar-width: thin;
            scrollbar-color: rgba(197,173,237,0.4) transparent;
        }
        .modal-footer {
            flex-shrink: 0;
            padding: 16px 26px;
            border-top: 1px solid rgba(197,173,237,0.2);
            background: rgba(255,255,255,0.7);
        }

        /* ── CODE BLOCK ── */
        .code-wrap {
            border-radius: 18px;
            border: 1px solid rgba(197,173,237,0.3);
            overflow: hidden;
            background: linear-gradient(135deg, #12122a, #1a1a3e);
            flex-shrink: 0;
        }
        .code-titlebar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            background: rgba(255,255,255,0.06);
            border-bottom: 1px solid rgba(197,173,237,0.15);
            flex-wrap: wrap;
            gap: 8px;
        }
        .code-copy-btn {
            background: linear-gradient(135deg, var(--c-purp), var(--c-blue2));
            color: white; border: none; padding: 5px 12px; border-radius: 8px;
            font-family: 'Outfit'; font-weight: 700; font-size: 0.72rem;
            cursor: pointer; display: flex; align-items: center; gap: 5px;
            transition: opacity 0.2s, transform 0.15s;
        }
        .code-copy-btn:hover { opacity: 0.85; transform: translateY(-1px); }
        .code-pre {
            margin: 0; padding: 14px 16px;
            font-family: 'Fira Code', 'Courier New', monospace;
            font-size: 0.68rem; line-height: 1.75;
            color: #c8c8f0; white-space: pre;
            display: block; min-width: max-content;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* ── INFO CARD ── */
        .info-card {
            padding: 12px 16px;
            background: linear-gradient(135deg, rgba(248,171,235,0.15), rgba(197,173,237,0.15));
            border: 1px solid rgba(248,171,235,0.35);
            border-radius: 16px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            font-size: 0.83rem;
            color: #6060a0;
            font-weight: 600;
            line-height: 1.6;
        }
        .warn-card {
            padding: 12px 16px;
            background: rgba(255,200,100,0.15);
            border: 1px solid rgba(255,180,0,0.3);
            border-radius: 16px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            font-size: 0.83rem;
            color: #806020;
            font-weight: 600;
            line-height: 1.6;
        }

        /* ── TOAST ── */
        #toastContainer {
            position: fixed; bottom: 24px; right: 24px;
            z-index: 1000;
            display: flex; flex-direction: column; gap: 10px;
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 60px 30px;
        }
        .empty-state i { font-size: 3.5rem; color: #d0c0e8; margin-bottom: 18px; }
        .empty-state h3 { font-size: 1.1rem; font-weight: 800; color: #6060a0; margin-bottom: 8px; }
        .empty-state p { font-size: 0.88rem; color: #a0a0c0; font-weight: 600; line-height: 1.6; }

        /* ── LABEL BADGE ── */
        .badge-groceries { background: rgba(3,105,161,0.12); color: #0369a1; padding: 3px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; }
        .badge-jajan     { background: rgba(225,29,72,0.12);  color: #e11d48; padding: 3px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; }

        /* ── SKELETON ── */
        .skeleton {
            background: linear-gradient(90deg, rgba(197,173,237,0.15) 25%, rgba(197,173,237,0.3) 50%, rgba(197,173,237,0.15) 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 20px;
        }
        @keyframes shimmer {
            0%   { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* ── ANIMATIONS ── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeInUp 0.5s ease forwards; }

        /* ── FOOTER ── */
        .site-footer {
            text-align: center;
            padding: 28px 24px;
            font-size: 0.82rem;
            color: #b0a0d0;
            font-weight: 600;
            border-top: 1px solid rgba(197,173,237,0.2);
        }

        /* ── RESPONSIVE ── */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .charts-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 18px; }

        .input-group {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 14px;
            align-items: end;
        }

        /* Mobile brand text */
        @media (max-width: 500px) {
            .brand-text-full { display: none !important; }
            .glass-nav { padding: 12px 16px; }
            .glass-nav .glass-btn { 
                padding: 0 !important; 
                width: 42px !important; 
                height: 42px !important; 
                border-radius: 50% !important; 
                display: flex !important; 
                align-items: center !important; 
                justify-content: center !important; 
            }
            .glass-nav .glass-btn i { font-size: 1.15rem; margin: 0 !important; }
        }
        @media (max-width: 640px) {
            .stats-grid { grid-template-columns: 1fr; }
            .main-container { padding: 20px 14px 50px; }
            .input-group { grid-template-columns: 1fr; }
            .input-group .fetch-btn { width: 100%; }
            .stat-card { padding: 18px; }
            .glass-panel { padding: 20px 18px !important; }
            .chart-container { min-height: 220px !important; }
        }
        @media (max-width: 768px) and (min-width: 641px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 900px) {
            .charts-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            #setupModal { padding: 0 !important; align-items: flex-end !important; }
            .modal-panel { max-width: 100% !important; max-height: 92vh !important; border-radius: 28px 28px 0 0 !important; }
            .modal-header { padding: 16px 18px 14px !important; }
            .modal-body   { padding: 14px 16px !important; }
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(197,173,237,0.4); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(197,173,237,0.7); }
    </style>
</head>
<body>

    <!-- AURORA BACKGROUND -->
    <div class="aurora-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- NAV — identical structure to dashboard.blade.php -->
    <nav class="glass-nav">
        <a href="/" style="display:flex; align-items:center; gap:12px; text-decoration:none;">
            <div style="width:45px; height:45px; border-radius:16px; background:linear-gradient(135deg, var(--c-purp), var(--c-pink1)); display:flex; align-items:center; justify-content:center; color:white; font-size:1.2rem; font-weight:800; box-shadow:0 4px 15px rgba(197,173,237,0.4); flex-shrink:0;">
                K
            </div>
            <h1 class="brand-text-full" style="margin:0; font-size:1.8rem; font-weight:800; color:#4a4a4a; letter-spacing:-0.5px;">Keranjang<span style="color:var(--c-purp);">Pintar</span></h1>
        </a>
        <div style="display:flex; gap:10px; align-items:center;">
            <a href="/" class="glass-btn">
                <i class="fa-solid fa-house" style="color:var(--c-purp);"></i>
                <span class="brand-text-full">Beranda</span>
            </a>
            <button onclick="toggleSetupModal(true)" class="glass-btn" style="display:flex; align-items:center; gap:8px;">
                <i class="fa-brands fa-google-drive" style="color:var(--c-blue2);"></i>
                <span class="brand-text-full" style="font-size:0.85rem;">Setup Sheet</span>
            </button>
            <button onclick="window.location.href='/'" class="glass-btn" style="border-radius:50%; width:45px; height:45px; padding:0; display:flex; align-items:center; justify-content:center;" title="Pengaturan">
                <i class="fa-solid fa-gear" style="color:var(--c-blue2); font-size:1.2rem;"></i>
            </button>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <main class="main-container">

        <!-- Connection Panel -->
        <div class="glass-panel" style="padding: 24px 28px;">
            <div class="section-heading" style="margin-bottom:18px;">
                <div class="icon-badge" style="background:linear-gradient(135deg,var(--c-purp),var(--c-blue2));">
                    <i class="fa-solid fa-link"></i>
                </div>
                Koneksi Spreadsheet
            </div>
            <div class="input-group">
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:700; color:#9090b0; margin-bottom:8px; text-transform:uppercase; letter-spacing:1px;">Google Apps Script URL</label>
                    <input type="url" id="inputScriptUrlDash"
                           class="modern-input"
                           placeholder="https://script.google.com/macros/s/.../exec">
                    <p style="margin:6px 0 0; font-size:0.78rem; color:#a0a0c0; font-weight:600;">URL yang sama dari Pengaturan di halaman utama. Klik <strong style="color:var(--c-purp);">Setup Script</strong> untuk tutorial.</p>
                </div>
                <div>
                    <button id="btnFetchData" onclick="fetchData()" class="fetch-btn" style="white-space:nowrap;">
                        <i class="fa-solid fa-download"></i> Ambil Data
                    </button>
                </div>
            </div>
        </div>

        <!-- Skeleton -->
        <div id="loadingSkeleton" style="display:none;">
            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:18px;">
                <div class="skeleton" style="height:110px; border-radius:20px;"></div>
                <div class="skeleton" style="height:110px; border-radius:20px;"></div>
                <div class="skeleton" style="height:110px; border-radius:20px;"></div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div id="statsSection" style="display:none;">
            <div class="stats-grid">
                <!-- Total Spending -->
                <div class="glass-panel stat-card">
                    <div>
                        <div class="stat-label">Total Pengeluaran</div>
                        <div id="statTotalSpending" class="stat-value">Rp 0</div>
                        <div id="statSheetLabel" class="stat-sub">Dari semua sheet</div>
                    </div>
                    <div class="stat-icon" style="background:linear-gradient(135deg,var(--c-purp),var(--c-pink1));">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>
                <!-- Total Transactions -->
                <div class="glass-panel stat-card">
                    <div>
                        <div class="stat-label">Total Transaksi</div>
                        <div id="statTotalTransactions" class="stat-value">0 Baris</div>
                        <div class="stat-sub">Jumlah baris data</div>
                    </div>
                    <div class="stat-icon" style="background:linear-gradient(135deg,var(--c-pink1),var(--c-pink2));">
                        <i class="fa-solid fa-box"></i>
                    </div>
                </div>
                <!-- Months -->
                <div class="glass-panel stat-card">
                    <div>
                        <div class="stat-label">Periode</div>
                        <div id="statMonthCount" class="stat-value">0 Bulan</div>
                        <div class="stat-sub">Data tersedia</div>
                    </div>
                    <div class="stat-icon" style="background:linear-gradient(135deg,var(--c-blue1),var(--c-blue2));">
                        <i class="fa-solid fa-calendar"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div id="chartSection" style="display:none;">
            <div class="charts-grid">
                <!-- Bar Chart -->
                <div class="glass-panel" style="padding:24px 28px;">
                    <div class="section-heading">
                        <div class="icon-badge" style="background:linear-gradient(135deg,var(--c-blue1),var(--c-blue2));">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        Perbandingan Pengeluaran Bulanan
                    </div>
                    <div class="chart-container">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
                <!-- Donut Chart -->
                <div class="glass-panel" style="padding:24px 28px;">
                    <div class="section-heading">
                        <div class="icon-badge" style="background:linear-gradient(135deg,var(--c-purp),var(--c-pink1));">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        Pengeluaran by Kategori
                    </div>
                    <div class="chart-container" style="min-height:240px;">
                        <canvas id="topItemsChart"></canvas>
                    </div>
                    <div id="categoryBreakdownLegend" style="margin-top:12px; display:flex; flex-direction:column; gap:6px; font-size:0.82rem; font-weight:700;"></div>
                </div>
            </div>
        </div>

        <!-- Monthly Breakdown -->
        <div id="monthlyBreakdownSection" style="display:none;">
            <div class="glass-panel" style="padding:24px 28px;">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; flex-wrap:wrap; gap:10px;">
                    <div class="section-heading">
                        <div class="icon-badge" style="background:linear-gradient(135deg,var(--c-blue1),var(--c-blue2));">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        Detail Per Bulan
                    </div>
                    <div style="display:flex; gap:8px;">
                        <button onclick="toggleAllMonths(true)" style="background:rgba(197,173,237,0.15); border:1px solid rgba(197,173,237,0.3); color:#7060b0; padding:6px 14px; border-radius:10px; font-family:'Outfit'; font-weight:700; font-size:0.78rem; cursor:pointer; transition:0.2s;" onmouseover="this.style.background='rgba(197,173,237,0.3)'" onmouseout="this.style.background='rgba(197,173,237,0.15)'">
                            <i class="fa-solid fa-expand" style="margin-right:4px;"></i>Buka Semua
                        </button>
                        <button onclick="toggleAllMonths(false)" style="background:rgba(160,160,192,0.1); border:1px solid rgba(160,160,192,0.2); color:#9090b0; padding:6px 14px; border-radius:10px; font-family:'Outfit'; font-weight:700; font-size:0.78rem; cursor:pointer; transition:0.2s;" onmouseover="this.style.background='rgba(160,160,192,0.2)'" onmouseout="this.style.background='rgba(160,160,192,0.1)'">
                            <i class="fa-solid fa-compress" style="margin-right:4px;"></i>Tutup Semua
                        </button>
                    </div>
                </div>
                <div id="monthlyAccordionContainer" style="display:flex; flex-direction:column; gap:10px;"></div>
            </div>
        </div>

        <!-- Comparison Section -->
        <div id="comparisonSection" style="display:none;">
            <div class="glass-panel" style="padding:24px 28px;">
                <div class="section-heading" style="margin-bottom:18px;">
                    <div class="icon-badge" style="background:linear-gradient(135deg,var(--c-pink1),var(--c-purp));">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    Perbandingan Antar Sheet
                </div>
                <div class="chart-container" style="min-height:320px;"><canvas id="comparisonChart"></canvas></div>
                <div id="comparisonSummary" style="display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:12px; margin-top:16px;"></div>
            </div>
        </div>

        <!-- Empty State -->
        <div id="emptyDashboardState" class="glass-panel empty-state fade-in">
            <i class="fa-solid fa-chart-pie"></i>
            <h3>Belum Ada Data Dashboard</h3>
            <p>Masukkan URL Google Apps Script kamu di atas, lalu klik <strong style="color:var(--c-purp);">Ambil Data</strong> untuk melihat data pengeluaran.</p>
            <p style="margin-top:8px;">Belum setup? Klik <strong style="color:var(--c-pink1);">Setup Script</strong> di navbar untuk panduan lengkap.</p>
        </div>

    </main>


    <!-- SETUP SCRIPT MODAL -->
    <div id="setupModal" class="modal-overlay">
        <div class="modal-panel" id="setupModalContainer">

            <!-- Header -->
            <div class="modal-header">
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="
                        width: 48px; height: 48px; border-radius: 16px; flex-shrink: 0;
                        background: linear-gradient(135deg, var(--c-purp), var(--c-blue2));
                        display: flex; align-items: center; justify-content: center;
                        box-shadow: 0 6px 16px rgba(197,173,237,0.45);
                    ">
                        <i class="fa-brands fa-google-drive" style="color:white; font-size:1.3rem;"></i>
                    </div>
                    <div>
                        <h2 style="margin:0; font-size:1.15rem; font-weight:800; color:#3a3a5c; letter-spacing:-0.3px;">Setup Google Spreadsheet</h2>
                        <p style="margin:2px 0 0; font-size:0.8rem; color:#9090b0; font-weight:600;">Tambahkan fungsi doGet() &mdash; sekali setup, seumur hidup</p>
                    </div>
                </div>
                <button onclick="toggleSetupModal(false)" style="
                    width: 36px; height: 36px; border-radius: 50%; border: none; flex-shrink: 0;
                    background: rgba(197,173,237,0.2); color: #7070a0; cursor: pointer;
                    display: flex; align-items: center; justify-content: center;
                    font-size: 1rem; transition: background 0.2s, transform 0.15s; line-height: 1;
                " onmouseover="this.style.background='rgba(197,173,237,0.4)'; this.style.transform='scale(1.1)';" onmouseout="this.style.background='rgba(197,173,237,0.2)'; this.style.transform='scale(1)';">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Scrollable Body -->
            <div class="modal-body">

                <!-- Steps 1-3 (purple) -->
                <div style="display:flex; flex-direction:column; gap:10px;">
                    <div style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(197,173,237,0.1); border-radius:18px; border:1px solid rgba(197,173,237,0.22); transition:background 0.2s; cursor:default;" onmouseover="this.style.background='rgba(197,173,237,0.18)'" onmouseout="this.style.background='rgba(197,173,237,0.1)'">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-purp),var(--c-pink1));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(197,173,237,0.4);">1</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;min-width:0;">Buka <strong style="color:#3a3a5c;">Apps Script</strong> dari Spreadsheet yang sama</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(197,173,237,0.1); border-radius:18px; border:1px solid rgba(197,173,237,0.22); transition:background 0.2s; cursor:default;" onmouseover="this.style.background='rgba(197,173,237,0.18)'" onmouseout="this.style.background='rgba(197,173,237,0.1)'">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-purp),var(--c-pink1));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(197,173,237,0.4);">2</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;min-width:0;">Tambahkan kode di bawah fungsi <strong style="color:#3a3a5c;">doPost()</strong> yang sudah ada, lalu tempel kode berikut:</span>
                    </div>
                </div>

                <!-- Code Block -->
                <div id="analyticsCodeWrap" style="
                    border-radius: 20px;
                    border: 1px solid rgba(197,173,237,0.3);
                    overflow: hidden;
                    box-shadow: 0 8px 24px rgba(0,0,0,0.18);
                    background: linear-gradient(135deg, #12122a 0%, #1a1a3e 100%);
                    flex-shrink: 0;
                    display: block;
                    width: 100%;
                ">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 16px; background:rgba(255,255,255,0.06); border-bottom:1px solid rgba(197,173,237,0.15); gap:10px; flex-wrap:wrap;">
                        <div style="display:flex; gap:7px; align-items:center; flex-shrink:0;">
                            <span style="width:11px;height:11px;border-radius:50%;background:#ff5f57;display:inline-block;"></span>
                            <span style="width:11px;height:11px;border-radius:50%;background:#febc2e;display:inline-block;"></span>
                            <span style="width:11px;height:11px;border-radius:50%;background:#28c840;display:inline-block;"></span>
                            <span style="margin-left:6px;font-family:monospace;font-size:0.72rem;color:rgba(197,173,237,0.55);">Code.gs &mdash; doGet() function</span>
                        </div>
                        <button onclick="copySetupCode()" style="
                            background: linear-gradient(135deg, var(--c-purp), var(--c-blue2));
                            color: white; border: none; padding: 6px 14px; border-radius: 10px;
                            font-family: 'Outfit'; font-weight: 700; font-size: 0.75rem;
                            cursor: pointer; display: flex; align-items: center; gap: 6px;
                            transition: opacity 0.2s, transform 0.15s; flex-shrink: 0;
                            box-shadow: 0 4px 12px rgba(197,173,237,0.4); white-space: nowrap;
                        " onmouseover="this.style.opacity='0.85'; this.style.transform='translateY(-1px)';" onmouseout="this.style.opacity='1'; this.style.transform='translateY(0)';">
                            <i class="fa-solid fa-copy"></i> Salin Kode
                        </button>
                    </div>
                    <div style="overflow-x: auto; width: 100%; -webkit-overflow-scrolling: touch;">
                        <pre id="setupScriptCode" style="
                            margin: 0;
                            padding: 16px 18px;
                            font-family: 'Fira Code', 'Courier New', monospace;
                            font-size: 0.7rem;
                            line-height: 1.75;
                            color: #c8c8f0;
                            white-space: pre;
                            display: block;
                            min-width: max-content;
                            background: transparent;
                        ">function doGet(e) {
  try {
    var action = (e &amp;&amp; e.parameter &amp;&amp; e.parameter.action) || "";
    var ss = SpreadsheetApp.getActiveSpreadsheet();

    if (action === "getSheetNames") {
      var sheets = ss.getSheets().map(function(s) {
        return s.getName();
      });
      return ContentService.createTextOutput(
        JSON.stringify({ success: true, sheets: sheets })
      ).setMimeType(ContentService.MimeType.JSON);
    }

    if (action === "getData") {
      var sheetName = (e &amp;&amp; e.parameter &amp;&amp; e.parameter.sheet) || null;
      var sheet = sheetName ? ss.getSheetByName(sheetName) : ss.getActiveSheet();

      if (!sheet) {
        return ContentService.createTextOutput(
          JSON.stringify({ success: false, error: "Sheet not found: " + sheetName })
        ).setMimeType(ContentService.MimeType.JSON);
      }

      var data = sheet.getDataRange().getValues();
      if (data.length === 0) {
        return ContentService.createTextOutput(
          JSON.stringify({ success: true, sheetName: sheet.getName(), data: [] })
        ).setMimeType(ContentService.MimeType.JSON);
      }

      var headers = data[0];
      var rows = [];
      for (var i = 1; i &lt; data.length; i++) {
        var obj = {};
        for (var j = 0; j &lt; headers.length; j++) {
          obj[headers[j]] = data[i][j];
        }
        rows.push(obj);
      }

      return ContentService.createTextOutput(
        JSON.stringify({ success: true, sheetName: sheet.getName(), data: rows })
      ).setMimeType(ContentService.MimeType.JSON);
    }

    return ContentService.createTextOutput(
      JSON.stringify({ success: false, error: "Unknown action: " + action })
    ).setMimeType(ContentService.MimeType.JSON);

  } catch (error) {
    return ContentService.createTextOutput(
      JSON.stringify({ success: false, error: error.toString() })
    ).setMimeType(ContentService.MimeType.JSON);
  }
}</pre>
                    </div>
                </div>

                <!-- Steps 3-6 (blue) -->
                <div style="display:flex; flex-direction:column; gap:10px;">
                    <div style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(162,210,255,0.12); border-radius:18px; border:1px solid rgba(162,210,255,0.25); transition:background 0.2s;" onmouseover="this.style.background='rgba(162,210,255,0.2)'" onmouseout="this.style.background='rgba(162,210,255,0.12)'">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-blue1),var(--c-blue2));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(162,210,255,0.4);">3</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;">Klik <strong style="color:#3a3a5c;">Save</strong> (Ctrl+S) &rarr; lalu <strong style="color:#3a3a5c;">Deploy &gt; New Deployment</strong></span>
                    </div>
                    <div style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(162,210,255,0.12); border-radius:18px; border:1px solid rgba(162,210,255,0.25); transition:background 0.2s;" onmouseover="this.style.background='rgba(162,210,255,0.2)'" onmouseout="this.style.background='rgba(162,210,255,0.12)'">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-blue1),var(--c-blue2));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(162,210,255,0.4);">4</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;">Pilih Type: <strong style="color:#3a3a5c;">Web App</strong> &bull; Execute as: <strong style="color:#3a3a5c;">Me</strong> &bull; Access: <strong style="color:#3a3a5c;">Anyone</strong> &rarr; <strong style="color:#3a3a5c;">Deploy</strong></span>
                    </div>
                    <div style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(162,210,255,0.12); border-radius:18px; border:1px solid rgba(162,210,255,0.25); transition:background 0.2s;" onmouseover="this.style.background='rgba(162,210,255,0.2)'" onmouseout="this.style.background='rgba(162,210,255,0.12)'">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-blue1),var(--c-blue2));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(162,210,255,0.4);">5</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;">Salin <strong style="color:#3a3a5c;">Web App URL</strong> baru dan tempel di kolom URL di atas <i class="fa-solid fa-arrow-up" style="font-size:0.75rem;"></i></span>
                    </div>
                </div>

                <!-- Info tip -->
                <div style="
                    display: flex; gap: 12px; align-items: flex-start;
                    padding: 14px 16px;
                    background: linear-gradient(135deg, rgba(248,171,235,0.15), rgba(197,173,237,0.15));
                    border: 1px solid rgba(248,171,235,0.35);
                    border-radius: 18px;
                ">
                    <i class="fa-solid fa-circle-info" style="color:var(--c-purp); font-size:1rem; margin-top:2px; flex-shrink:0;"></i>
                    <p style="margin:0; font-size:0.83rem; color:#6060a0; line-height:1.6; font-weight:600;">
                        Setiap <strong>New Deployment</strong> menghasilkan URL baru &mdash; selalu gunakan URL terbaru.
                        Kode ini sudah mendukung fungsi <strong>doGet()</strong> untuk membaca data sheet.
                    </p>
                </div>

            </div>

            <!-- Sticky Footer -->
            <div style="flex-shrink:0; padding:18px 26px; border-top:1px solid rgba(197,173,237,0.2); background:rgba(255,255,255,0.7);">
                <button onclick="toggleSetupModal(false)" class="action-btn" style="width:100%; padding:14px; font-size:0.95rem; border-radius:16px;">
                    <i class="fa-solid fa-check" style="margin-right:8px;"></i>Siap! Tutup Panduan
                </button>
            </div>

        </div>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" style="position:fixed; bottom:24px; right:24px; z-index:1000; display:flex; flex-direction:column; gap:10px;"></div>

    <!-- ==========================================
         JAVASCRIPT LOGIC
         ========================================== -->
    <script>



        // ==========================================
        // WEB AUDIO CONTEXT
        // ==========================================
        let audioCtx = null;
        
        function getAudioContext() {
            if (!audioCtx) {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            return audioCtx;
        }

        function playPopSound() {
            try {
                const ctx = getAudioContext();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.type = 'sine';
                osc.frequency.setValueAtTime(400, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(1200, ctx.currentTime + 0.12);
                gain.gain.setValueAtTime(0.3, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.12);
                osc.start();
                osc.stop(ctx.currentTime + 0.13);
            } catch (e) {}
        }

        function playChimeSound() {
            try {
                const ctx = getAudioContext();
                const now = ctx.currentTime;
                const playCoin = (delay, pitch) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(pitch, now + delay);
                    gain.gain.setValueAtTime(0.15, now + delay);
                    gain.gain.exponentialRampToValueAtTime(0.01, now + delay + 0.15);
                    osc.start(now + delay);
                    osc.stop(now + delay + 0.16);
                };
                playCoin(0, 987.77);
                playCoin(0.08, 1318.51);
                playCoin(0.16, 1567.98);
            } catch (e) {}
        }


        // ==========================================
        // APPLICATION STATE
        // ==========================================
        let loadedSheets = {};  // { sheetName: { data: [...], color: '...' } }
        let monthlyChartInstance = null;
        let topItemsChartInstance = null;
        let comparisonChartInstance = null;

        // Premium vibrant chart colors
        const CHART_COLORS = [
            { bg: 'rgba(99, 102, 241, 0.85)', border: '#4f46e5' },   // Indigo
            { bg: 'rgba(236, 72, 153, 0.85)', border: '#db2777' },   // Pink
            { bg: 'rgba(14, 165, 233, 0.85)', border: '#0284c7' },   // Sky
            { bg: 'rgba(139, 92, 246, 0.85)', border: '#7c3aed' },   // Violet
            { bg: 'rgba(244, 63, 94, 0.85)', border: '#e11d48' },    // Rose
            { bg: 'rgba(16, 185, 129, 0.85)', border: '#059669' },   // Emerald
            { bg: 'rgba(245, 158, 11, 0.85)', border: '#d97706' },   // Amber
            { bg: 'rgba(20, 184, 166, 0.85)', border: '#0d9488' }    // Teal
        ];

        const MONTH_NAMES_ID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        document.addEventListener('DOMContentLoaded', () => {
            // Load script URL from localStorage (shared with main app)
            const savedUrl = localStorage.getItem('kp_script_url') || '';
            const input = document.getElementById('inputScriptUrlDash');
            input.value = savedUrl;
            if (window.AppConfig && window.AppConfig.hasEnvScriptUrl) {
                input.placeholder = "Terkonfigurasi di server (.env) - Isi untuk menimpa";
            }
        });

        // ==========================================
        // FETCH DATA
        // ==========================================
        function fetchData() {
            const scriptUrl = document.getElementById('inputScriptUrlDash').value.trim();
            const hasEnvScriptUrl = window.AppConfig && window.AppConfig.hasEnvScriptUrl;

            if (!scriptUrl && !hasEnvScriptUrl) {
                showToast('Masukkan URL Apps Script terlebih dahulu!', 'error');
                return;
            }

            // Save URL for reuse
            if (scriptUrl) {
                localStorage.setItem('kp_script_url', scriptUrl);
            }

            // Show loading
            const skelEl = document.getElementById('loadingSkeleton');
            if (skelEl) skelEl.style.display = 'block';
            const btn = document.getElementById('btnFetchData');
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner animate-spin"></i> Mengambil data...';

            // We don't send sheet_name, so the backend uses the default sheet or gets all data
            fetch('{{ route("fetch.sheet.data") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ script_url: scriptUrl })
            })
            .then(async response => {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
                const skelEl2 = document.getElementById('loadingSkeleton');
                if (skelEl2) skelEl2.style.display = 'none';
                if (!response.ok) {
                    const e = await response.json();
                    throw new Error(e.message || 'Gagal mengambil data.');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const sheetKey = data.sheetName || 'Data Pengeluaran';
                    
                    // Clear previous data so we just focus on the latest fetch
                    loadedSheets = {}; 
                    
                    const colorIndex = 0;
                    loadedSheets[sheetKey] = {
                        data: data.data,
                        color: CHART_COLORS[colorIndex]
                    };
                    
                    playChimeSound();
                    confetti({ particleCount: 50, spread: 50, origin: { y: 0.7 } });
                    showToast(`Data berhasil dimuat! (${data.data.length} baris)`, 'success');

                    processAndRenderDashboard();
                } else {
                    showToast(data.message || 'Gagal mengambil data.', 'error');
                }
            })
            .catch(error => {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
                const skelEl3 = document.getElementById('loadingSkeleton');
                if (skelEl3) skelEl3.style.display = 'none';
                console.error(error);
                showToast(error.message || 'Terjadi kesalahan.', 'error');
            });
        }


        // ==========================================
        // PROCESS DATA & RENDER DASHBOARD
        // ==========================================
        function processAndRenderDashboard() {
            const sheetNames = Object.keys(loadedSheets);
            
            if (sheetNames.length === 0) {
                // Show empty state
                document.getElementById('emptyDashboardState').style.display = 'block';
                document.getElementById('statsSection').style.display = 'none';
                document.getElementById('chartSection').style.display = 'none';
                document.getElementById('monthlyBreakdownSection').style.display = 'none';
                document.getElementById('comparisonSection').style.display = 'none';
                return;
            }

            document.getElementById('emptyDashboardState').style.display = 'none';

            // Combine all data from all sheets
            let allRows = [];
            sheetNames.forEach(name => {
                const sheetData = loadedSheets[name].data;
                sheetData.forEach(row => {
                    allRows.push({ ...row, _sheetName: name });
                });
            });

            // Parse dates and aggregate by month
            const monthlyData = {};
            let totalSpending = 0;
            let totalTransactions = allRows.length;
            const itemTotals = {};

            allRows.forEach(row => {
                const dateStr = row['Tanggal'] || row['tanggal'] || '';
                const totalPrice = parseNumber(row['Total Harga (Rp)'] || row['total'] || row['Total'] || 0);
                const itemName = row['Nama Barang'] || row['nama'] || row['Nama'] || 'Tidak diketahui';
                const qty = parseNumber(row['Jumlah (Qty)'] || row['qty'] || row['Qty'] || 1);
                const unitPrice = parseNumber(row['Harga Satuan (Rp)'] || row['harga'] || row['Harga'] || 0);
                const category = row['Kategori'] || row['kategori'] || row['Category'] || row['category'] || 'Groceries';
                
                // Calculate effective total
                const effectiveTotal = totalPrice > 0 ? totalPrice : (qty * unitPrice);
                totalSpending += effectiveTotal;

                // Parse date to get month key
                const monthKey = parseDateToMonthKey(dateStr);
                if (monthKey) {
                    if (!monthlyData[monthKey]) {
                        monthlyData[monthKey] = { total: 0, items: [], count: 0 };
                    }
                    monthlyData[monthKey].total += effectiveTotal;
                    monthlyData[monthKey].count += 1;
                    monthlyData[monthKey].items.push({
                        name: itemName,
                        qty: qty,
                        unitPrice: unitPrice,
                        total: effectiveTotal,
                        notes: row['Catatan / Notes'] || row['notes'] || row['Notes'] || '',
                        category: category,
                        date: formatDate(dateStr),
                        sheet: row._sheetName
                    });
                }

                // Aggregate category totals for category chart
                const normCat = (category === 'Jajan') ? 'Jajan' : 'Groceries';
                if (!itemTotals[normCat]) {
                    itemTotals[normCat] = 0;
                }
                itemTotals[normCat] += effectiveTotal;
            });

            // Sort month keys chronologically
            const sortedMonthKeys = Object.keys(monthlyData).sort();
            const monthCount = sortedMonthKeys.length;

            // Update stat cards
            document.getElementById('statsSection').style.display = 'block';
            animateCounterTo('statTotalSpending', totalSpending, true);
            animateCounterTo('statTotalTransactions', totalTransactions, false, ' Baris');
            animateCounterTo('statMonthCount', monthCount, false, ' Bulan');
            
            const sheetLabel = sheetNames.length === 1 ? `Sheet: ${sheetNames[0]}` : `Dari ${sheetNames.length} sheet`;
            document.getElementById('statSheetLabel').textContent = sheetLabel;

            // Render charts
            renderMonthlyChart(monthlyData, sortedMonthKeys);
            renderTopItemsChart(itemTotals);
            document.getElementById('chartSection').style.display = 'block';

            // Render monthly breakdown
            renderMonthlyBreakdown(monthlyData, sortedMonthKeys);
            document.getElementById('monthlyBreakdownSection').style.display = 'block';

            // Render comparison if multi-sheet
            if (sheetNames.length >= 2) {
                renderComparisonChart(sheetNames, sortedMonthKeys);
                document.getElementById('comparisonSection').style.display = 'block';
            } else {
                document.getElementById('comparisonSection').style.display = 'none';
            }
        }


        // ==========================================
        // PARSE HELPERS
        // ==========================================
        function formatDate(dateStr) {
            if (!dateStr) return '-';
            // Already in d/m/yyyy
            if (typeof dateStr === 'string' && dateStr.includes('/') && dateStr.length <= 10) return dateStr;
            let d = null;
            if (typeof dateStr === 'string') {
                const parts = dateStr.split('/');
                if (parts.length === 3) {
                    d = new Date(parts[2], parseInt(parts[1])-1, parts[0]);
                } else {
                    d = new Date(dateStr);
                }
            } else {
                d = new Date(dateStr);
            }
            if (!d || isNaN(d.getTime())) return String(dateStr).substring(0,10);
            return `${d.getDate()} ${MONTH_NAMES_ID[d.getMonth()]} ${d.getFullYear()}`;
        }

        function parseNumber(val) {
            if (typeof val === 'number') return val;
            if (typeof val === 'string') {
                // Remove currency symbols, dots as thousands separator, etc
                const cleaned = val.replace(/[^0-9.,\-]/g, '').replace(/\./g, '').replace(',', '.');
                return parseFloat(cleaned) || 0;
            }
            return 0;
        }

        function parseDateToMonthKey(dateStr) {
            if (!dateStr) return null;
            
            // Handle various date formats
            let date = null;
            
            if (typeof dateStr === 'string') {
                // Try d/M/yyyy format (from the Apps Script)
                const parts = dateStr.split('/');
                if (parts.length === 3) {
                    const day = parseInt(parts[0]);
                    const month = parseInt(parts[1]);
                    const year = parseInt(parts[2]);
                    if (day && month && year) {
                        return `${year}-${String(month).padStart(2, '0')}`;
                    }
                }
                
                // Try ISO format or other parseable formats
                date = new Date(dateStr);
            } else if (typeof dateStr === 'number') {
                // Could be a serial date number from Google Sheets
                date = new Date(dateStr);
            } else if (dateStr instanceof Date) {
                date = dateStr;
            }

            if (date && !isNaN(date.getTime())) {
                const year = date.getFullYear();
                const month = date.getMonth() + 1;
                if (year > 1970 && year < 2100) {
                    return `${year}-${String(month).padStart(2, '0')}`;
                }
            }

            return null;
        }

        function monthKeyToLabel(key) {
            const parts = key.split('-');
            const year = parts[0];
            const monthIndex = parseInt(parts[1]) - 1;
            return `${MONTH_NAMES_ID[monthIndex]} ${year}`;
        }

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
        }

        function escapeHtml(text) {
            if (!text) return '';
            return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }


        // ==========================================
        // ANIMATED COUNTER
        // ==========================================
        function animateCounterTo(elementId, targetValue, isRupiah = false, suffix = '') {
            const el = document.getElementById(elementId);
            const startValue = 0;
            const duration = 800;
            const startTime = performance.now();

            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                // Ease out cubic
                const eased = 1 - Math.pow(1 - progress, 3);
                const currentValue = Math.round(startValue + (targetValue - startValue) * eased);

                if (isRupiah) {
                    el.textContent = formatRupiah(currentValue);
                } else {
                    el.textContent = currentValue.toLocaleString('id-ID') + suffix;
                }

                if (progress < 1) {
                    requestAnimationFrame(update);
                }
            }
            requestAnimationFrame(update);
        }


        // ==========================================
        // CHARTS
        // ==========================================
        function renderMonthlyChart(monthlyData, sortedKeys) {
            const ctx = document.getElementById('monthlyChart').getContext('2d');

            if (monthlyChartInstance) monthlyChartInstance.destroy();

            const labels = sortedKeys.map(key => monthKeyToLabel(key));
            const data   = sortedKeys.map(key => monthlyData[key].total);

            // Aurora gradient bars
            const barColors    = sortedKeys.map((_, i) => CHART_COLORS[i % CHART_COLORS.length].bg);
            const borderColors = sortedKeys.map((_, i) => CHART_COLORS[i % CHART_COLORS.length].border);

            monthlyChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Total Pengeluaran',
                        data,
                        backgroundColor: barColors,
                        borderColor: borderColors,
                        borderWidth: 2,
                        borderRadius: 16,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 900, easing: 'easeOutQuart' },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(255,255,255,0.97)',
                            titleColor: '#3a3a5c',
                            bodyColor: '#7060b0',
                            borderColor: 'rgba(197,173,237,0.4)',
                            borderWidth: 1,
                            cornerRadius: 16,
                            padding: 14,
                            titleFont: { family: 'Outfit', size: 13, weight: '800' },
                            bodyFont:  { family: 'Outfit', size: 12, weight: '600' },
                            callbacks: {
                                label: ctx => ' ' + formatRupiah(ctx.parsed.y)
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(197,173,237,0.12)' },
                            border: { dash: [4, 4] },
                            ticks: {
                                font: { family: 'Outfit', size: 11, weight: '700' },
                                color: '#9090b0',
                                callback: v => {
                                    if (v >= 1000000) return 'Rp ' + (v/1000000).toFixed(1) + 'jt';
                                    if (v >= 1000)    return 'Rp ' + (v/1000).toFixed(0) + 'rb';
                                    return 'Rp ' + v;
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Outfit', size: 11, weight: '700' }, color: '#9090b0' }
                        }
                    }
                }
            });
        }

        function renderTopItemsChart(categoryTotals) {
            const ctx = document.getElementById('topItemsChart').getContext('2d');

            if (topItemsChartInstance) topItemsChartInstance.destroy();

            // Vibrant category colors
            const CATEGORY_COLORS = {
                'Groceries': { bg: 'rgba(14, 165, 233, 0.85)',  border: '#0284c7' }, // Sky
                'Jajan':     { bg: 'rgba(236, 72, 153, 0.85)', border: '#db2777' }, // Pink
            };
            const CATEGORY_EMOJI = { 'Groceries': '🛒', 'Jajan': '🍬' };

            const cats         = Object.keys(categoryTotals).filter(k => categoryTotals[k] > 0);
            const labels       = cats;
            const data         = cats.map(c => categoryTotals[c]);
            const colors       = cats.map(c => CATEGORY_COLORS[c]?.bg     || 'rgba(197,173,237,0.7)');
            const borderColors = cats.map(c => CATEGORY_COLORS[c]?.border || '#9b82d4');
            const totalAll     = data.reduce((a, b) => a + b, 0);

            topItemsChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [{
                        data,
                        backgroundColor: colors,
                        borderColor: borderColors,
                        borderWidth: 3,
                        hoverOffset: 10,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    animation: { animateRotate: true, duration: 1100 },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { family: 'Outfit', size: 12, weight: '700' },
                                color: '#7060b0',
                                padding: 14,
                                usePointStyle: true,
                                pointStyleWidth: 10,
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255,255,255,0.97)',
                            titleColor: '#3a3a5c',
                            bodyColor: '#7060b0',
                            borderColor: 'rgba(197,173,237,0.4)',
                            borderWidth: 1,
                            cornerRadius: 16,
                            padding: 14,
                            titleFont: { family: 'Outfit', size: 13, weight: '800' },
                            bodyFont:  { family: 'Outfit', size: 12, weight: '600' },
                            callbacks: {
                                label: ctx => {
                                    const pct = totalAll > 0 ? ((ctx.parsed / totalAll) * 100).toFixed(1) : 0;
                                    return ` ${formatRupiah(ctx.parsed)} (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // Render legend below chart
            const legendEl = document.getElementById('categoryBreakdownLegend');
            if (legendEl) {
                legendEl.innerHTML = '';
                cats.forEach(cat => {
                    const pct = totalAll > 0 ? ((categoryTotals[cat] / totalAll) * 100).toFixed(1) : 0;
                    const row = document.createElement('div');
                    row.style.cssText = 'display:flex; align-items:center; justify-content:space-between; gap:8px; padding:7px 10px; border-radius:12px; background:rgba(255,255,255,0.6);';
                    row.innerHTML = `
                        <span style="display:flex; align-items:center; gap:7px; font-weight:800; color:#3a3a5c; font-family:'Outfit'; font-size:0.85rem;">
                            <span style="width:12px; height:12px; border-radius:50%; background:${CATEGORY_COLORS[cat]?.border}; display:inline-block; flex-shrink:0;"></span>
                            ${CATEGORY_EMOJI[cat] || ''} ${cat}
                        </span>
                        <span style="color:${CATEGORY_COLORS[cat]?.border}; font-weight:900; font-size:0.85rem; font-family:'Outfit';">${pct}% &bull; ${formatRupiah(categoryTotals[cat])}</span>
                    `;
                    legendEl.appendChild(row);
                });
            }
        }

        function renderComparisonChart(sheetNames) {
            const ctx = document.getElementById('comparisonChart').getContext('2d');
            
            if (comparisonChartInstance) {
                comparisonChartInstance.destroy();
            }

            // Collect all unique months across all sheets
            const allMonths = new Set();
            const sheetMonthlyData = {};

            sheetNames.forEach(name => {
                sheetMonthlyData[name] = {};
                loadedSheets[name].data.forEach(row => {
                    const dateStr = row['Tanggal'] || row['tanggal'] || '';
                    const totalPrice = parseNumber(row['Total Harga (Rp)'] || row['total'] || row['Total'] || 0);
                    const qty = parseNumber(row['Jumlah (Qty)'] || row['qty'] || row['Qty'] || 1);
                    const unitPrice = parseNumber(row['Harga Satuan (Rp)'] || row['harga'] || row['Harga'] || 0);
                    const effectiveTotal = totalPrice > 0 ? totalPrice : (qty * unitPrice);
                    
                    const monthKey = parseDateToMonthKey(dateStr);
                    if (monthKey) {
                        allMonths.add(monthKey);
                        if (!sheetMonthlyData[name][monthKey]) {
                            sheetMonthlyData[name][monthKey] = 0;
                        }
                        sheetMonthlyData[name][monthKey] += effectiveTotal;
                    }
                });
            });

            const sortedMonths = Array.from(allMonths).sort();
            const labels = sortedMonths.map(key => monthKeyToLabel(key));

            const datasets = sheetNames.map((name, index) => {
                const color = loadedSheets[name].color;
                return {
                    label: name,
                    data: sortedMonths.map(key => sheetMonthlyData[name][key] || 0),
                    backgroundColor: color.bg,
                    borderColor: color.border,
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                };
            });

            comparisonChartInstance = new Chart(ctx, {
                type: 'bar',
                data: { labels, datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 900, easing: 'easeOutQuart' },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: { family: 'Outfit', size: 12, weight: '700' },
                                color: '#7060b0',
                                padding: 16,
                                usePointStyle: true,
                                pointStyleWidth: 10,
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255,255,255,0.97)',
                            titleColor: '#3a3a5c',
                            bodyColor: '#7060b0',
                            borderColor: 'rgba(197,173,237,0.4)',
                            borderWidth: 1,
                            cornerRadius: 16,
                            padding: 14,
                            titleFont: { family: 'Outfit', size: 13, weight: '800' },
                            bodyFont:  { family: 'Outfit', size: 12, weight: '600' },
                            callbacks: {
                                label: ctx => ` ${ctx.dataset.label}: ${formatRupiah(ctx.parsed.y)}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(197,173,237,0.12)' },
                            border: { dash: [4,4] },
                            ticks: {
                                font: { family: 'Outfit', size: 11, weight: '700' },
                                color: '#9090b0',
                                callback: v => {
                                    if (v >= 1000000) return 'Rp ' + (v/1000000).toFixed(1) + 'jt';
                                    if (v >= 1000)    return 'Rp ' + (v/1000).toFixed(0) + 'rb';
                                    return 'Rp ' + v;
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Outfit', size: 11, weight: '700' }, color: '#9090b0' }
                        }
                    }
                }
            });

            // Render comparison summary cards
            renderComparisonSummary(sheetNames, sheetMonthlyData);
        }

        function renderComparisonSummary(sheetNames, sheetMonthlyData) {
            const container = document.getElementById('comparisonSummary');
            container.innerHTML = '';

            // Find max total for bar width calculation
            let maxTotal = 0;
            const sheetTotals = {};
            sheetNames.forEach(name => {
                const total = Object.values(sheetMonthlyData[name]).reduce((a, b) => a + b, 0);
                sheetTotals[name] = total;
                if (total > maxTotal) maxTotal = total;
            });

            sheetNames.forEach((name, index) => {
                const total = sheetTotals[name];
                const color = loadedSheets[name].color;
                const barWidth = maxTotal > 0 ? (total / maxTotal * 100) : 0;

                const card = document.createElement('div');
                card.style.cssText = `
                    background:rgba(255,255,255,0.6);
                    backdrop-filter:blur(10px);
                    border-radius:18px;
                    padding:16px 18px;
                    border:1px solid rgba(197,173,237,0.2);
                    box-shadow:0 4px 14px rgba(197,173,237,0.1);
                `;
                card.innerHTML = `
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;gap:8px;">
                        <span style="font-weight:800;font-size:0.85rem;color:#3a3a5c;display:flex;align-items:center;gap:8px;font-family:'Outfit';">
                            <span style="width:12px;height:12px;border-radius:50%;background:${color.border};display:inline-block;flex-shrink:0;"></span>
                            ${escapeHtml(name)}
                        </span>
                        <span style="font-weight:900;font-size:0.88rem;color:${color.border};font-family:'Outfit';white-space:nowrap;">${formatRupiah(total)}</span>
                    </div>
                    <div style="width:100%;height:8px;background:rgba(197,173,237,0.15);border-radius:99px;overflow:hidden;">
                        <div class="comparison-bar" style="width:0%;height:100%;border-radius:99px;background:linear-gradient(90deg,${color.bg},${color.border});transition:width 0.8s cubic-bezier(0.34,1.56,0.64,1);"></div>
                    </div>
                `;
                container.appendChild(card);

                // Animate bar width
                setTimeout(() => {
                    card.querySelector('.comparison-bar').style.width = barWidth + '%';
                }, 100 + index * 150);
            });
        }


        // ==========================================
        // MONTHLY BREAKDOWN ACCORDION
        // ==========================================
        function renderMonthlyBreakdown(monthlyData, sortedKeys) {
            const container = document.getElementById('monthlyAccordionContainer');
            container.innerHTML = '';

            sortedKeys.forEach((key, index) => {
                const data = monthlyData[key];
                const label = monthKeyToLabel(key);
                const isLatest = index === sortedKeys.length - 1;
                const color = CHART_COLORS[index % CHART_COLORS.length];
                const monthAbbr = MONTH_NAMES_ID[parseInt(key.split('-')[1]) - 1]?.substring(0, 3) || '?';

                // Trend icon (pure text/emoji)
                let trendHtml = '';
                if (index > 0) {
                    const diff = data.total - monthlyData[sortedKeys[index-1]].total;
                    if (diff > 0) trendHtml = `<span style="color:#e11d48;font-size:0.72rem;font-weight:800;">▲</span>`;
                    else if (diff < 0) trendHtml = `<span style="color:#4f46e5;font-size:0.72rem;font-weight:800;">▼</span>`;
                    else trendHtml = `<span style="color:#9090b0;font-size:0.72rem;">—</span>`;
                }

                const monthDiv = document.createElement('div');
                monthDiv.style.cssText = `
                    background: rgba(255,255,255,0.55);
                    backdrop-filter: blur(12px);
                    -webkit-backdrop-filter: blur(12px);
                    border-radius: 20px;
                    border: 1px solid rgba(197,173,237,0.2);
                    overflow: hidden;
                    box-shadow: 0 4px 16px rgba(197,173,237,0.12);
                    opacity: 0;
                    transform: translateY(10px);
                    transition: box-shadow 0.2s;
                `;

                monthDiv.innerHTML = `
                    <button onclick="toggleMonthAccordion(this)" style="
                        width:100%; display:flex; align-items:center; justify-content:space-between;
                        padding:16px 20px; background:transparent; border:none; cursor:pointer;
                        text-align:left; gap:12px;
                        transition: background 0.2s;
                        font-family:'Outfit',sans-serif;
                    " onmouseover="this.style.background='rgba(197,173,237,0.12)'" onmouseout="this.style.background='transparent'">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div style="
                                width:48px; height:48px; border-radius:16px; flex-shrink:0;
                                background:linear-gradient(135deg,${color.bg},${color.border});
                                display:flex; flex-direction:column; align-items:center; justify-content:center;
                                box-shadow:0 4px 12px rgba(197,173,237,0.35);
                            ">
                                <span style="font-size:0.55rem;font-weight:700;color:rgba(255,255,255,0.75);letter-spacing:1px;text-transform:uppercase;">${monthAbbr}</span>
                                <span style="font-size:0.8rem;font-weight:900;color:white;">${key.split('-')[0].substring(2)}</span>
                            </div>
                            <div>
                                <div style="font-size:0.95rem;font-weight:800;color:#3a3a5c;margin-bottom:2px;">${label}</div>
                                <div style="font-size:0.78rem;font-weight:600;color:#9090b0;">${data.count} transaksi</div>
                            </div>
                        </div>
                        <div style="display:flex; align-items:center; gap:10px; flex-shrink:0;">
                            ${trendHtml}
                            <span style="font-size:1rem;font-weight:900;color:${color.border};">${formatRupiah(data.total)}</span>
                            <span class="accordion-arrow" style="color:#b0a0d0;font-size:0.8rem;transition:transform 0.3s;">&#9660;</span>
                        </div>
                    </button>
                    <div class="accordion-content" style="max-height:0;overflow:hidden;transition:max-height 0.42s cubic-bezier(0.4,0,0.2,1);">
                        <div style="padding:0 18px 18px;">
                            <div style="overflow-x:auto;border-radius:16px;background:rgba(240,236,255,0.4);border:1px solid rgba(197,173,237,0.2);">
                                <table style="width:100%;border-collapse:collapse;min-width:520px;font-family:'Outfit',sans-serif;">
                                    <thead>
                                        <tr style="background:rgba(197,173,237,0.18);">
                                            <th style="padding:10px 14px;font-size:0.72rem;font-weight:800;color:#7060b0;text-align:left;white-space:nowrap;">Tanggal</th>
                                            <th style="padding:10px 14px;font-size:0.72rem;font-weight:800;color:#7060b0;text-align:left;">Nama Barang</th>
                                            <th style="padding:10px 14px;font-size:0.72rem;font-weight:800;color:#7060b0;text-align:center;">Qty</th>
                                            <th style="padding:10px 14px;font-size:0.72rem;font-weight:800;color:#7060b0;text-align:right;">Harga</th>
                                            <th style="padding:10px 14px;font-size:0.72rem;font-weight:800;color:#7060b0;text-align:right;">Total</th>
                                            <th style="padding:10px 14px;font-size:0.72rem;font-weight:800;color:#7060b0;text-align:left;">Kategori</th>
                                            <th style="padding:10px 14px;font-size:0.72rem;font-weight:800;color:#7060b0;text-align:left;">Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${data.items.map((item, i) => `
                                            <tr style="
                                                background:${i%2===0 ? 'rgba(255,255,255,0.55)' : 'rgba(248,244,255,0.55)'};
                                                transition:background 0.15s;
                                            " onmouseover="this.style.background='rgba(197,173,237,0.18)'" onmouseout="this.style.background='${i%2===0 ? 'rgba(255,255,255,0.55)' : 'rgba(248,244,255,0.55)'}'">
                                                <td style="padding:10px 14px;font-size:0.78rem;font-weight:700;color:#8080a0;white-space:nowrap;">${escapeHtml(item.date)}</td>
                                                <td style="padding:10px 14px;font-size:0.88rem;font-weight:800;color:#3a3a5c;">${escapeHtml(item.name)}</td>
                                                <td style="padding:10px 14px;font-size:0.82rem;font-weight:700;color:#7060b0;text-align:center;">${item.qty}×</td>
                                                <td style="padding:10px 14px;font-size:0.78rem;font-weight:600;color:#9090b0;text-align:right;white-space:nowrap;">${formatRupiah(item.unitPrice)}</td>
                                                <td style="padding:10px 14px;font-size:0.88rem;font-weight:900;color:${color.border};text-align:right;white-space:nowrap;">${formatRupiah(item.total)}</td>
                                                <td style="padding:10px 14px;font-size:0.78rem;font-weight:700;text-align:left;">
                                                    ${item.category === 'Jajan'
                                                        ? '<span style="background:rgba(244,63,94,0.12);color:#e11d48;padding:3px 10px;border-radius:20px;font-size:0.72rem;font-weight:800;">🍬 Jajan</span>'
                                                        : '<span style="background:rgba(79,70,229,0.1);color:#4f46e5;padding:3px 10px;border-radius:20px;font-size:0.72rem;font-weight:800;">🛒 Groceries</span>'
                                                    }
                                                </td>
                                                <td style="padding:10px 14px;font-size:0.78rem;font-weight:600;color:#a0a0c0;">${escapeHtml(item.notes)}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                `;

                container.appendChild(monthDiv);

                // Staggered fade-in
                setTimeout(() => {
                    monthDiv.style.transition = 'opacity 0.4s ease, transform 0.4s ease, box-shadow 0.2s';
                    monthDiv.style.opacity = '1';
                    monthDiv.style.transform = 'translateY(0)';
                }, index * 80);

                // Auto-open latest month
                if (isLatest) {
                    setTimeout(() => {
                        const btn = monthDiv.querySelector('button');
                        toggleMonthAccordion(btn);
                    }, sortedKeys.length * 80 + 200);
                }
            });
        }

        function toggleMonthAccordion(button) {
            const content = button.nextElementSibling;
            const arrow = button.querySelector('.accordion-arrow');
            const isOpen = content.style.maxHeight && content.style.maxHeight !== '0px';

            if (isOpen) {
                content.style.maxHeight = '0px';
                arrow.style.transform = 'rotate(0deg)';
            } else {
                content.style.maxHeight = content.scrollHeight + 'px';
                arrow.style.transform = 'rotate(180deg)';
            }
            playPopSound();
        }

        function toggleAllMonths(open) {
            const buttons = document.querySelectorAll('#monthlyAccordionContainer button');
            buttons.forEach(btn => {
                const content = btn.nextElementSibling;
                const arrow = btn.querySelector('.accordion-arrow');
                if (open) {
                    content.style.maxHeight = content.scrollHeight + 'px';
                    arrow.style.transform = 'rotate(180deg)';
                } else {
                    content.style.maxHeight = '0px';
                    arrow.style.transform = 'rotate(0deg)';
                }
            });
            playPopSound();
        }


        // ==========================================
        // MODAL
        // ==========================================
        function toggleSetupModal(show) {
            const modal = document.getElementById('setupModal');
            const panel = document.getElementById('setupModalContainer');
            if (show) {
                modal.style.display = 'flex';
                setTimeout(() => {
                    panel.style.transform = 'scale(1) translateY(0)';
                    panel.style.opacity = '1';
                }, 10);
                playPopSound();
            } else {
                panel.style.transform = 'scale(0.93) translateY(16px)';
                panel.style.opacity = '0';
                setTimeout(() => { modal.style.display = 'none'; }, 300);
                playPopSound();
            }
        }

        function copySetupCode() {
            const rawText = document.getElementById('setupScriptCode').innerText;
            function onSuccess() {
                showToast('Kode berhasil disalin! 📋', 'success');
                playPopSound();
            }
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(rawText).then(onSuccess).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }
            function fallbackCopy() {
                const ta = document.createElement('textarea');
                ta.value = rawText;
                ta.style.cssText = 'position:fixed;left:-9999px;top:-9999px;opacity:0;';
                document.body.appendChild(ta);
                ta.focus(); ta.select();
                try {
                    if (document.execCommand('copy')) onSuccess();
                    else showToast('Gagal menyalin kode.', 'error');
                } catch(e) {
                    showToast('Gagal menyalin kode.', 'error');
                } finally {
                    document.body.removeChild(ta);
                }
            }
        }


        // ==========================================
        // TOAST NOTIFICATIONS
        // ==========================================
        function showToast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');

            let bg = 'rgba(255,255,255,0.95)';
            let icon = '💡';
            let border = 'rgba(197,173,237,0.4)';

            if (type === 'success') { bg = 'rgba(236,255,245,0.97)'; icon = '🎉'; border = 'rgba(52,211,153,0.5)'; }
            else if (type === 'error') { bg = 'rgba(255,240,242,0.97)'; icon = '💥'; border = 'rgba(244,63,94,0.5)'; }
            else if (type === 'warning') { bg = 'rgba(255,251,235,0.97)'; icon = '⚠️'; border = 'rgba(251,191,36,0.5)'; }

            toast.style.cssText = `
                background: ${bg};
                backdrop-filter: blur(16px);
                border: 1px solid ${border};
                color: #3a3a5c;
                font-family: 'Outfit', sans-serif;
                font-weight: 700;
                padding: 12px 20px;
                border-radius: 18px;
                box-shadow: 0 8px 24px rgba(197,173,237,0.25);
                display: flex;
                align-items: center;
                gap: 10px;
                max-width: 360px;
                pointer-events: auto;
                transform: translateY(20px);
                opacity: 0;
                transition: all 0.35s cubic-bezier(0.34,1.56,0.64,1);
            `;
            toast.innerHTML = `<span style="font-size:1.2rem;">${icon}</span><span style="font-size:0.88rem;">${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => { toast.style.transform = 'translateY(0)'; toast.style.opacity = '1'; }, 10);
            setTimeout(() => {
                toast.style.transform = 'translateY(20px)';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 400);
            }, 4500);
        }
    </script>
</body>
</html>
