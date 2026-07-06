<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>KeranjangPintar — Smart Receipt Scanner</title>
    
    <script>
        window.AppConfig = {
            hasEnvGeminiKey: {{ (config('services.gemini.key') ?: env('GEMINI_API_KEY')) ? 'true' : 'false' }},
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
    
    <style>
        :root {
            --c-purp: #C5ADED;
            --c-pink1: #F8ABEB;
            --c-pink2: #FFC8DD;
            --c-blue1: #BCE0FF;
            --c-blue2: #A2D2FF;
        }
        
        * { box-sizing: border-box; }
        
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #fcfcfc;
            color: #2c2c2c;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* 1. AURORA BACKGROUND (Animated Mesh Gradient) */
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
        .blob-1 {
            top: -10%; left: -10%; width: 50vw; height: 50vw;
            background: var(--c-purp);
        }
        .blob-2 {
            bottom: -20%; right: -10%; width: 60vw; height: 60vw;
            background: var(--c-pink1);
            animation-delay: -3s;
        }
        .blob-3 {
            top: 40%; left: 40%; width: 40vw; height: 40vw;
            background: var(--c-blue1);
            animation-delay: -6s;
        }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, -50px) scale(1.1); }
        }

        /* 2. GLASSMORPHISM BASE */
        .glass-panel {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 10px 40px rgba(197, 173, 237, 0.15);
        }

        /* 3. NAVIGATION */
        .glass-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 32px;
            margin-bottom: 32px;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.6);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .glass-btn {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.8);
            padding: 10px 20px;
            border-radius: 14px;
            color: #4a4a4a;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }
        .glass-btn:hover {
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 15px rgba(197, 173, 237, 0.3);
            transform: translateY(-2px);
        }

        /* 4. MAIN BENTO GRID */
        .main-grid {
            display: grid;
            grid-template-columns: 3fr 7fr;
            gap: 24px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px 40px;
        }
        @media (max-width: 992px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
        }

        /* 5. SIDEBAR CARDS */
        .stat-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            background: linear-gradient(145deg, rgba(255,255,255,0.9), rgba(255,255,255,0.4));
            border-radius: 20px;
            margin-bottom: 16px;
            box-shadow: 0 8px 20px rgba(197, 173, 237, 0.1);
            border: 1px solid white;
        }
        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* 6. UPLOAD AREA */
        .upload-area {
            border: 2px dashed var(--c-purp);
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            background: rgba(255,255,255,0.3);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            min-height: 250px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .upload-area:hover {
            background: rgba(255,255,255,0.6);
            transform: translateY(-2px);
            border-color: var(--c-pink1);
        }

        /* 7. TABLES & INPUTS */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }
        th {
            text-align: left;
            padding: 0 16px 8px;
            color: #888;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        td {
            padding: 16px;
            background: rgba(255,255,255,0.7);
            border: none;
        }
        tr td:first-child { border-radius: 16px 0 0 16px; }
        tr td:last-child { border-radius: 0 16px 16px 0; }

        input {
            width: 100%;
            border: none;
            background: transparent;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            outline: none;
            color: #4a4a4a;
        }
        .cat-toggle-btn {
            width: 100%;
            border: 1px solid rgba(197,173,237,0.3);
            background: rgba(255,255,255,0.7);
            font-family: 'Outfit', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            outline: none;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 12px;
            transition: all 0.2s;
            text-align: center;
            display: inline-block;
        }
        .cat-toggle-btn:hover {
            background: rgba(255,255,255,0.95);
            border-color: var(--c-purp);
            box-shadow: 0 4px 10px rgba(197,173,237,0.15);
        }
        .cat-toggle-btn.cat-jajan {
            color: #db2777;
            border-color: rgba(236,72,153,0.3);
            background: rgba(236,72,153,0.08);
        }
        .cat-toggle-btn.cat-groceries {
            color: #0284c7;
            border-color: rgba(14,165,233,0.3);
            background: rgba(14,165,233,0.08);
        }

        /* 8. BUTTONS */
        .action-btn {
            background: linear-gradient(135deg, var(--c-purp), var(--c-blue2));
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Outfit';
            box-shadow: 0 6px 16px rgba(197,173,237,0.3);
            transition: 0.3s;
        }
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(197,173,237,0.4);
        }
        .action-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            filter: grayscale(1);
        }

        /* 9. MODAL */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(8px);
            display: none; align-items: center; justify-content: center;
            z-index: 100;
        }
        .modal-content {
            background: white;
            padding: 32px;
            border-radius: 24px;
            width: 90%; max-width: 400px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            position: relative;
        }
        .modal-input {
            width: 100%; padding: 14px;
            background: #f0f0f0; border-radius: 12px;
            margin: 12px 0 24px; border: 1px solid transparent;
        }
        .modal-input:focus {
            background: white; border-color: var(--c-purp);
        }
        .close-btn {
            position: absolute; top: 16px; right: 16px;
            background: #f0f0f0; border: none;
            width: 32px; height: 32px; border-radius: 50%;
            cursor: pointer; color: #888;
        }

        /* ---- SETUP MODAL RESPONSIVE ---- */
        #setupModal { box-sizing: border-box; }
        #setupModalPanel {
            box-sizing: border-box;
        }
        @media (max-width: 600px) {
            #setupModal {
                padding: 0 !important;
                align-items: flex-end !important;
            }
            #setupModalPanel {
                max-width: 100% !important;
                max-height: 92vh !important;
                border-radius: 28px 28px 0 0 !important;
                border-bottom: none !important;
            }
            #setupModalHeader { padding: 18px 18px 14px !important; }
            #setupModalBody   { padding: 16px 16px !important; gap: 12px !important; }
            #setupModalFooter { padding: 14px 18px 20px !important; }
            .setup-step-card  { padding: 12px 14px !important; border-radius: 14px !important; }
            .setup-step-card span { font-size: 0.85rem !important; }
            #setupCodeWrap .code-titlebar { flex-wrap: wrap; gap: 8px !important; }
        }
        @media (max-width: 600px) {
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
    </style>
</head>
<body>

    <!-- AURORA ANIMATION -->
    <div class="aurora-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- HEADER / NAVIGATION -->
    <nav class="glass-nav">
        <a href="/" style="display:flex; align-items:center; gap:12px; text-decoration:none;">
            <div style="width:45px; height:45px; border-radius:16px; background:linear-gradient(135deg, var(--c-purp), var(--c-pink1)); display:flex; align-items:center; justify-content:center; color:white; font-size:1.2rem; font-weight:800; box-shadow: 0 4px 15px rgba(197, 173, 237, 0.4); flex-shrink:0;">
                K
            </div>
            <h1 class="brand-text-full" style="margin:0; font-size:1.8rem; font-weight:800; color:#4a4a4a; letter-spacing:-0.5px;">Keranjang<span style="color:var(--c-purp)">Pintar</span></h1>
        </a>
        <div style="display:flex; gap:10px; align-items:center;">
            <a href="/analytics" class="glass-btn" style="display:flex; align-items:center; gap:8px;">
                <i class="fa-solid fa-chart-pie" style="color:var(--c-purp)"></i> 
                <span class="brand-text-full">Analytics</span>
            </a>
            <button onclick="toggleSetupModal(true)" class="glass-btn" style="display:flex; align-items:center; gap:8px;">
                <i class="fa-brands fa-google-drive" style="color:var(--c-blue2);"></i>
                <span class="brand-text-full" style="font-size:0.85rem;">Setup Sheet</span>
            </button>
            <button onclick="toggleSettingsModal(true)" class="glass-btn" style="border-radius: 50%; width: 45px; height: 45px; padding:0; display:flex; align-items:center; justify-content:center;" title="Pengaturan">
                <i class="fa-solid fa-gear" style="color:var(--c-blue2); font-size:1.2rem;"></i>
            </button>
        </div>
    </nav>

    <!-- BENTO GRID -->
    <div class="main-grid">
        
        <!-- SIDEBAR -->
        <div class="sidebar glass-panel" style="padding: 24px; display:flex; flex-direction:column;">
            
            <div id="demoWarning" style="display:none; background:rgba(255,240,245,0.8); padding:16px; border-radius:16px; margin-bottom:20px; border:1px solid var(--c-pink2);">
                <h4 style="margin:0 0 4px; color:#e11d48;"><i class="fa-solid fa-triangle-exclamation"></i> Mode Demo</h4>
                <p style="margin:0; font-size:0.85rem; color:#888;">Set API Key di Pengaturan untuk AI asli.</p>
            </div>

            <h2 style="margin:0 0 16px; font-weight:800; color:#4a4a4a;">Ringkasan</h2>
            
            <div class="stat-card">
                <div class="icon-circle" style="background: linear-gradient(135deg, var(--c-purp), var(--c-pink1));">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <div>
                    <h3>Total Belanja</h3>
                    <h2 id="totalSpentText">Rp 0</h2>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="icon-circle" style="background: linear-gradient(135deg, var(--c-blue1), var(--c-blue2));">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <div>
                    <h3>Jumlah Barang</h3>
                    <h2 id="totalItemsText">0 Item</h2>
                </div>
            </div>

            <!-- Category Pie Chart -->
            <div style="margin-top: 8px; padding: 16px; background: linear-gradient(145deg, rgba(255,255,255,0.9), rgba(255,255,255,0.4)); border-radius: 20px; border: 1px solid white; box-shadow: 0 8px 20px rgba(197, 173, 237, 0.1);">
                <h3 style="margin: 0 0 12px; font-size: 0.9rem; font-weight: 700; color: #4a4a4a; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-chart-pie" style="color: var(--c-purp);"></i> By Kategori
                </h3>
                <div id="categoryChartWrap" style="display:none;">
                    <canvas id="categoryChart" style="max-height: 170px;"></canvas>
                    <div id="categoryLegend" style="margin-top: 10px; display: flex; flex-direction: column; gap: 6px; font-size: 0.8rem; font-weight: 600;"></div>
                </div>
                <div id="categoryChartEmpty" style="text-align: center; color: #bbb; font-size: 0.8rem; padding: 12px 0;">
                    <i class="fa-solid fa-chart-pie" style="font-size: 1.5rem; margin-bottom: 6px; display:block;"></i>
                    Belum ada data
                </div>
            </div>

            <h2 style="margin:24px 0 16px; font-weight:800; color:#4a4a4a;">Scan Struk</h2>
            
            <div class="upload-area" id="imageArea" onclick="document.getElementById('fileInput').click()">
                <input type="file" id="fileInput" accept="image/*" style="display:none" onchange="handleImageFile(this.files[0])">
                <input type="file" id="cameraInput" accept="image/*" capture="environment" style="display:none" onchange="handleImageFile(this.files[0])">
                
                <div id="placeholderView">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size:3rem; color:var(--c-purp); margin-bottom:16px;"></i>
                    <p style="margin:0; font-weight:600; color:#4a4a4a;">Klik untuk Upload Foto</p>
                    <p style="margin:4px 0 16px; font-size:0.8rem; color:#888;">Format JPG/PNG (Max 10MB)</p>
                    <div style="display:flex; gap:8px; justify-content:center;">
                        <button style="background:var(--c-purp); color:white; border:none; padding:8px 16px; border-radius:12px; font-family:'Outfit'; cursor:pointer;" onclick="document.getElementById('fileInput').click(); event.stopPropagation();">Galeri</button>
                        <button style="background:var(--c-blue2); color:white; border:none; padding:8px 16px; border-radius:12px; font-family:'Outfit'; cursor:pointer;" onclick="document.getElementById('cameraInput').click(); event.stopPropagation();">Kamera</button>
                    </div>
                </div>
                
                <img id="receiptPreview" src="" alt="Preview" style="display:none; max-width:100%; max-height:200px; border-radius:12px; object-fit:contain; position:relative; z-index:10;">
                
                <div id="scanOverlay" style="display:none; position:absolute; inset:0; background:rgba(255,255,255,0.9); z-index:30; align-items:center; justify-content:center; flex-direction:column; border-radius:20px;">
                    <i class="fa-solid fa-robot fa-bounce" style="font-size:2.5rem; color:var(--c-purp); margin-bottom:16px;"></i>
                    <p style="font-weight:700; color:var(--c-purp);">AI membaca struk...</p>
                </div>
            </div>
            
            <div style="display:flex; gap:12px; margin-top:16px;">
                <button id="btnRemoveImage" onclick="removeImage()" style="display:none; padding:14px; border-radius:14px; border:none; background:#ffe4e6; color:#e11d48; cursor:pointer;"><i class="fa-solid fa-trash"></i></button>
                <button id="btnScan" class="action-btn" style="flex:1;" onclick="processReceipt()" disabled>Scan AI Sekarang</button>
            </div>

            <!-- Sheets Info -->
            <div style="margin-top:24px; padding:16px; background:rgba(255,255,255,0.5); border-radius:16px; border:1px solid rgba(255,255,255,0.8);">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                    <i class="fa-brands fa-google-drive" style="font-size:1.5rem; color:var(--c-blue2);"></i>
                    <div>
                        <h4 style="margin:0; font-size:0.9rem; color:#4a4a4a;">Target Google Sheets</h4>
                        <p id="targetSheetUrlText" style="margin:0; font-size:0.75rem; color:#888; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:200px;">Belum diatur</p>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- MAIN TABLE AREA -->
        <div class="glass-panel" style="padding: 32px; display:flex; flex-direction:column;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
                <h2 style="margin:0; font-weight:800; font-size:1.5rem; color:#4a4a4a;">Daftar Belanjaan</h2>
                <button class="action-btn outline" onclick="addNewRow()" style="padding:10px 16px; background:transparent; border:2px solid var(--c-purp); color:var(--c-purp);"><i class="fa-solid fa-plus"></i> Tambah Manual</button>
            </div>
            
            <div style="flex:1; overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th style="text-align:center;">Qty</th>
                            <th>Harga</th>
                            <th>Kategori</th>
                            <th>Catatan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="itemsTableBody">
                        <tr id="emptyStateRow">
                            <td colspan="6" style="text-align:center; padding:60px 20px; background:transparent;">
                                <div style="display:inline-block; padding:40px; border-radius:24px; border:2px dashed rgba(197,173,237,0.5); background:rgba(255,255,255,0.3);">
                                    <i class="fa-solid fa-basket-shopping" style="font-size:3rem; color:#ddd; margin-bottom:16px;"></i>
                                    <h3 style="margin:0 0 8px; color:#888;">Keranjang Masih Kosong</h3>
                                    <p style="margin:0; font-size:0.9rem; color:#aaa;">Upload struk belanja di samping, lalu tekan Scan.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div style="display:flex; gap:16px; margin-top:24px;">
                <button id="btnSendToSpreadsheet" class="action-btn" onclick="sendToSpreadsheet()" style="flex:1; font-size:1.1rem; padding:18px; background:linear-gradient(135deg, var(--c-pink1), var(--c-blue2));" disabled>
                    Kirim ke Google Sheets <i class="fa-solid fa-paper-plane" style="margin-left:8px;"></i>
                </button>
            </div>
        </div>

    </div>

    <!-- MODALS -->
    <div id="settingsModal" class="modal-overlay">
        <div class="modal-content">
            <button class="close-btn" onclick="toggleSettingsModal(false)"><i class="fa-solid fa-xmark"></i></button>
            <h2 style="margin:0 0 24px; font-weight:800; color:#4a4a4a; display:flex; align-items:center; gap:8px;">
                <i class="fa-solid fa-gear" style="color:var(--c-purp);"></i> Pengaturan
            </h2>
            
            <label style="font-weight:700; color:#666; font-size:0.9rem;">Gemini API Key</label>
            <input type="password" id="inputGeminiKey" class="modal-input" placeholder="AIzaSy...">
            <p style="margin:-16px 0 24px; font-size:0.8rem; color:#888;">Dapatkan gratis di <a href="https://aistudio.google.com/" target="_blank" style="color:var(--c-blue2);">Google AI Studio</a>.</p>
            
            <label style="font-weight:700; color:#666; font-size:0.9rem;">Google Apps Script URL (Opsional)</label>
            <input type="url" id="inputScriptUrl" class="modal-input" placeholder="https://script.google.com/...">
            
            <button class="action-btn" style="width:100%;" onclick="saveSettings()">Simpan Pengaturan</button>
        </div>
    </div>

    <!-- SETUP SHEET MODAL (redesigned: fixed overlay, internal scroll, glassmorphism) -->
    <div id="setupModal" style="
        display: none;
        position: fixed;
        inset: 0;
        z-index: 200;
        background: rgba(30, 20, 50, 0.55);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        align-items: center;
        justify-content: center;
        padding: 20px;
    ">
        <!-- Modal Panel -->
        <div id="setupModalPanel" style="
            width: 100%;
            max-width: 680px;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,0.95);
            box-shadow: 0 32px 64px rgba(197,173,237,0.25), 0 8px 24px rgba(0,0,0,0.12);
            overflow: hidden;
            transform: scale(0.93) translateY(16px);
            opacity: 0;
            transition: transform 0.28s cubic-bezier(0.34,1.56,0.64,1), opacity 0.22s ease;
        ">
            <!-- Sticky Header -->
            <div id="setupModalHeader" style="
                flex-shrink: 0;
                padding: 24px 28px 20px;
                background: linear-gradient(135deg, rgba(197,173,237,0.18) 0%, rgba(162,210,255,0.18) 100%);
                border-bottom: 1px solid rgba(197,173,237,0.25);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
            ">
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
                        <p style="margin:2px 0 0; font-size:0.8rem; color:#9090b0; font-weight:600;">6 langkah mudah — sekali setup, seumur hidup</p>
                    </div>
                </div>
                <button onclick="toggleSetupModal(false)" style="
                    width: 36px; height: 36px; border-radius: 50%; border: none; flex-shrink: 0;
                    background: rgba(197,173,237,0.2); color: #7070a0; cursor: pointer;
                    display: flex; align-items: center; justify-content: center;
                    font-size: 1rem; transition: background 0.2s, transform 0.15s;
                    line-height: 1;
                " onmouseover="this.style.background='rgba(197,173,237,0.4)'; this.style.transform='scale(1.1)';" onmouseout="this.style.background='rgba(197,173,237,0.2)'; this.style.transform='scale(1)';">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Scrollable Body -->
            <div id="setupModalBody" style="flex: 1; overflow-y: auto; padding: 24px 28px; display: flex; flex-direction: column; gap: 16px;
                scrollbar-width: thin; scrollbar-color: rgba(197,173,237,0.4) transparent;">

                <!-- Steps 1-3 -->
                <div style="display: flex; flex-direction: column; gap: 10px;">

                    <!-- Step 1 -->
                    <div class="setup-step-card" style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(197,173,237,0.1); border-radius:18px; border:1px solid rgba(197,173,237,0.22); transition:background 0.2s; cursor:default;" onmouseover="this.style.background='rgba(197,173,237,0.18)';" onmouseout="this.style.background='rgba(197,173,237,0.1)';">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-purp),var(--c-pink1));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(197,173,237,0.4);">1</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;min-width:0;">Buat Spreadsheet baru di <a href="https://sheets.google.com" target="_blank" style="color:var(--c-blue2);font-weight:800;text-decoration:none;border-bottom:2px solid rgba(162,210,255,0.5);">Google Sheets</a></span>
                    </div>

                    <!-- Step 2 -->
                    <div class="setup-step-card" style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(197,173,237,0.1); border-radius:18px; border:1px solid rgba(197,173,237,0.22); transition:background 0.2s; cursor:default;" onmouseover="this.style.background='rgba(197,173,237,0.18)';" onmouseout="this.style.background='rgba(197,173,237,0.1)';">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-purp),var(--c-pink1));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(197,173,237,0.4);">2</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;min-width:0;">Pilih menu <strong style="color:#3a3a5c;">Extensions &gt; Apps Script</strong></span>
                    </div>

                    <!-- Step 3 -->
                    <div class="setup-step-card" style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(197,173,237,0.1); border-radius:18px; border:1px solid rgba(197,173,237,0.22); cursor:default;">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-purp),var(--c-pink1));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(197,173,237,0.4);">3</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;min-width:0;">Hapus semua kode bawaan, lalu <strong style="color:#3a3a5c;">tempel kode di bawah ini:</strong></span>
                    </div>
                </div>

                <!-- Code Block -->
                <div id="setupCodeWrap" style="
                    border-radius: 20px;
                    border: 1px solid rgba(197,173,237,0.3);
                    overflow: hidden;
                    box-shadow: 0 8px 24px rgba(0,0,0,0.18);
                    background: linear-gradient(135deg, #12122a 0%, #1a1a3e 100%);
                    flex-shrink: 0;
                    display: block;
                    width: 100%;
                ">
                    <!-- Code title bar -->
                    <div class="code-titlebar" style="display:flex; align-items:center; justify-content:space-between; padding:10px 16px; background:rgba(255,255,255,0.06); border-bottom:1px solid rgba(197,173,237,0.15); gap:10px; flex-wrap:wrap;">
                        <div style="display:flex; gap:7px; align-items:center; flex-shrink:0;">
                            <span style="width:11px;height:11px;border-radius:50%;background:#ff5f57;display:inline-block;"></span>
                            <span style="width:11px;height:11px;border-radius:50%;background:#febc2e;display:inline-block;"></span>
                            <span style="width:11px;height:11px;border-radius:50%;background:#28c840;display:inline-block;"></span>
                            <span style="margin-left:6px;font-family:monospace;font-size:0.72rem;color:rgba(197,173,237,0.55);">Code.gs &mdash; Google Apps Script</span>
                        </div>
                        <button onclick="copySetupCode()" id="btnCopyCode" style="
                            background: linear-gradient(135deg, var(--c-purp), var(--c-blue2));
                            color: white; border: none; padding: 6px 14px; border-radius: 10px;
                            font-family: 'Outfit'; font-weight: 700; font-size: 0.75rem;
                            cursor: pointer; display: flex; align-items: center; gap: 6px;
                            transition: opacity 0.2s, transform 0.15s; flex-shrink: 0;
                            box-shadow: 0 4px 12px rgba(197,173,237,0.4);
                            white-space: nowrap;
                        " onmouseover="this.style.opacity='0.85'; this.style.transform='translateY(-1px)';" onmouseout="this.style.opacity='1'; this.style.transform='translateY(0)';">
                            <i class="fa-solid fa-copy"></i> Salin Kode
                        </button>
                    </div>
                    <!-- Code content with horizontal scroll -->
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
                        ">function doPost(e) {
  try {
    var data = JSON.parse(e.postData.contents);
    var sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();

    // Buat header otomatis jika sheet masih kosong
    if (sheet.getLastRow() === 0) {
      sheet.appendRow(["Tanggal", "Nama Barang", "Jumlah (Qty)",
        "Harga Satuan (Rp)", "Total Harga (Rp)", "Kategori",
        "Catatan / Notes"]);
    }

    var items = data.items;
    var today = new Date();
    var formattedDate = today.getDate() + "/" +
      (today.getMonth() + 1) + "/" + today.getFullYear();

    for (var i = 0; i &lt; items.length; i++) {
      var item = items[i];
      var qty   = Number(item.qty)   || 1;
      var price = Number(item.price) || 0;
      var total = qty * price;

      sheet.appendRow([
        formattedDate,
        item.name     || "",
        qty,
        price,
        total,
        item.category || "Groceries",
        item.notes    || ""
      ]);
    }

    return ContentService
      .createTextOutput(JSON.stringify({ success: true }))
      .setMimeType(ContentService.MimeType.JSON);

  } catch (err) {
    return ContentService
      .createTextOutput(JSON.stringify({
        success: false,
        error: err.toString()
      }))
      .setMimeType(ContentService.MimeType.JSON);
  }
}</pre>
                    </div>
                </div>

                <!-- Steps 4-6 -->
                <div style="display: flex; flex-direction: column; gap: 10px;">

                    <!-- Step 4 -->
                    <div style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(162,210,255,0.12); border-radius:18px; border:1px solid rgba(162,210,255,0.25); transition:background 0.2s;" onmouseover="this.style.background='rgba(162,210,255,0.2)';" onmouseout="this.style.background='rgba(162,210,255,0.12)';">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-blue1),var(--c-blue2));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(162,210,255,0.4);">4</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;">Klik <strong style="color:#3a3a5c;">Save</strong> (Ctrl+S) &rarr; lalu <strong style="color:#3a3a5c;">Deploy &gt; New Deployment</strong></span>
                    </div>

                    <!-- Step 5 -->
                    <div style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(162,210,255,0.12); border-radius:18px; border:1px solid rgba(162,210,255,0.25); transition:background 0.2s;" onmouseover="this.style.background='rgba(162,210,255,0.2)';" onmouseout="this.style.background='rgba(162,210,255,0.12)';">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-blue1),var(--c-blue2));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(162,210,255,0.4);">5</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;">Pilih Type: <strong style="color:#3a3a5c;">Web App</strong> &bull; Execute as: <strong style="color:#3a3a5c;">Me</strong> &bull; Access: <strong style="color:#3a3a5c;">Anyone</strong> &rarr; <strong style="color:#3a3a5c;">Deploy</strong></span>
                    </div>

                    <!-- Step 6 -->
                    <div style="display:flex; align-items:center; gap:14px; padding:14px 16px; background:rgba(162,210,255,0.12); border-radius:18px; border:1px solid rgba(162,210,255,0.25); transition:background 0.2s;" onmouseover="this.style.background='rgba(162,210,255,0.2)';" onmouseout="this.style.background='rgba(162,210,255,0.12)';">
                        <div style="width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--c-blue1),var(--c-blue2));display:flex;align-items:center;justify-content:center;font-weight:900;font-size:0.9rem;color:white;flex-shrink:0;box-shadow:0 4px 10px rgba(162,210,255,0.4);">6</div>
                        <span style="font-size:0.9rem;color:#4a4a6a;font-weight:600;">Salin <strong style="color:#3a3a5c;">Web App URL</strong>, tempel di <strong style="color:#3a3a5c;">Pengaturan <i class="fa-solid fa-gear"></i></strong></span>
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
                        Setiap <strong>New Deployment</strong> menghasilkan URL baru — selalu gunakan URL terbaru.
                        Kode ini sudah mendukung kolom <strong>Kategori</strong> (<em>Groceries / Jajan</em>) yang diisi otomatis oleh AI.
                    </p>
                </div>
            </div>

            <!-- Sticky Footer -->
            <div style="flex-shrink:0; padding:18px 28px; border-top:1px solid rgba(197,173,237,0.2); background:rgba(255,255,255,0.7);">
                <button onclick="toggleSetupModal(false)" class="action-btn" style="width:100%; padding:14px; font-size:0.95rem; border-radius:16px;">
                    <i class="fa-solid fa-check" style="margin-right:8px;"></i>Siap! Tutup Panduan
                </button>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div id="toastContainer" style="position:fixed; bottom:24px; right:24px; z-index:1000; display:flex; flex-direction:column; gap:12px;"></div>

    <!-- ==========================================
         JAVASCRIPT LOGIC
         ========================================== -->
    <script>
        // AUDIO
        let audioCtx = null;
        function getAudioContext() { if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)(); return audioCtx; }
        function playPopSound() {
            try {
                const ctx = getAudioContext();
                const osc = ctx.createOscillator(); const gain = ctx.createGain();
                osc.connect(gain); gain.connect(ctx.destination);
                osc.type = 'sine'; osc.frequency.setValueAtTime(400, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(1200, ctx.currentTime + 0.12);
                gain.gain.setValueAtTime(0.3, ctx.currentTime); gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.12);
                osc.start(); osc.stop(ctx.currentTime + 0.13);
            } catch (e) {}
        }

        let itemsList = [];
        let selectedFile = null;
        let categoryChartInstance = null;
        const CATEGORY_COLORS = {
            'Jajan':    { bg: 'rgba(225, 29, 72, 0.75)', border: '#e11d48' },
            'Groceries':{ bg: 'rgba(3, 105, 161, 0.75)', border: '#0369a1' },
        };

        document.addEventListener('DOMContentLoaded', () => {
            loadSettings(); updateWarningBanner(); renderTable();
        });

        function loadSettings() {
            const geminiKey = localStorage.getItem('kp_gemini_api_key') || '';
            const scriptUrl = localStorage.getItem('kp_script_url') || '';
            if(document.getElementById('inputGeminiKey')) document.getElementById('inputGeminiKey').value = geminiKey;
            if(document.getElementById('inputScriptUrl')) document.getElementById('inputScriptUrl').value = scriptUrl;
            
            const targetSheetUrlText = document.getElementById('targetSheetUrlText');
            if(targetSheetUrlText) {
                if (scriptUrl) targetSheetUrlText.innerText = scriptUrl;
                else if (window.AppConfig && window.AppConfig.hasEnvScriptUrl) targetSheetUrlText.innerText = "Konfigurasi bawaan sistem";
                else targetSheetUrlText.innerText = "Belum diatur";
            }
            updateSendButtonState();
        }

        function saveSettings() {
            const geminiKey = document.getElementById('inputGeminiKey').value.trim();
            const scriptUrl = document.getElementById('inputScriptUrl').value.trim();
            localStorage.setItem('kp_gemini_api_key', geminiKey);
            localStorage.setItem('kp_script_url', scriptUrl);
            loadSettings(); updateWarningBanner(); toggleSettingsModal(false);
            showToast('Pengaturan disimpan!', 'success'); playPopSound();
        }

        function updateWarningBanner() {
            const geminiKey = localStorage.getItem('kp_gemini_api_key') || '';
            const hasEnvGeminiKey = window.AppConfig && window.AppConfig.hasEnvGeminiKey;
            const warningBanner = document.getElementById('demoWarning');
            if (warningBanner) {
                warningBanner.style.display = (!geminiKey && !hasEnvGeminiKey) ? 'block' : 'none';
            }
        }

        function toggleSettingsModal(show) {
            const modal = document.getElementById('settingsModal');
            if (show) { modal.style.display = 'flex'; playPopSound(); } 
            else { modal.style.display = 'none'; playPopSound(); }
        }

        function toggleSetupModal(show) {
            const modal = document.getElementById('setupModal');
            const panel = document.getElementById('setupModalPanel');
            if (show) {
                modal.style.display = 'flex';
                // Trigger animation on next frame
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        panel.style.transform = 'scale(1) translateY(0)';
                        panel.style.opacity = '1';
                    });
                });
                playPopSound();
            } else {
                panel.style.transform = 'scale(0.93) translateY(16px)';
                panel.style.opacity = '0';
                setTimeout(() => { modal.style.display = 'none'; }, 250);
                playPopSound();
            }
        }

        function copySetupCode() {
            const pre = document.getElementById('setupScriptCode');
            const rawText = pre.innerText;
            const btn = document.getElementById('btnCopyCode');
            const orig = btn.innerHTML;

            function onSuccess() {
                btn.innerHTML = '<i class="fa-solid fa-check"></i> Tersalin!';
                btn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
                showToast('Kode berhasil disalin! 📋', 'success');
                playPopSound();
                setTimeout(() => {
                    btn.innerHTML = orig;
                    btn.style.background = 'linear-gradient(135deg, var(--c-purp), var(--c-blue2))';
                }, 2000);
            }

            function fallbackCopy() {
                const ta = document.createElement('textarea');
                ta.value = rawText;
                ta.style.cssText = 'position:fixed;left:-9999px;top:-9999px;opacity:0;';
                document.body.appendChild(ta);
                ta.focus();
                ta.select();
                try {
                    const ok = document.execCommand('copy');
                    if (ok) onSuccess();
                    else showToast('Gagal menyalin kode.', 'error');
                } catch (e) {
                    showToast('Gagal menyalin kode.', 'error');
                } finally {
                    document.body.removeChild(ta);
                }
            }

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(rawText).then(onSuccess).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }
        }

        function handleImageFile(file) {
            if (!file) return; selectedFile = file;
            if (file.size > 10 * 1024 * 1024) { showToast('Maksimal 10MB.', 'error'); return; }
            const reader = new FileReader();
            reader.onload = (e) => {
                document.getElementById('receiptPreview').src = e.target.result;
                document.getElementById('receiptPreview').style.display = 'block';
                document.getElementById('placeholderView').style.display = 'none';
                document.getElementById('btnRemoveImage').style.display = 'block';
                document.getElementById('btnScan').disabled = false;
                playPopSound();
            };
            reader.readAsDataURL(file);
        }

        function removeImage() {
            selectedFile = null;
            document.getElementById('fileInput').value = '';
            document.getElementById('cameraInput').value = '';
            document.getElementById('receiptPreview').src = '';
            document.getElementById('receiptPreview').style.display = 'none';
            document.getElementById('placeholderView').style.display = 'block';
            document.getElementById('btnRemoveImage').style.display = 'none';
            document.getElementById('btnScan').disabled = true;
            playPopSound();
        }

        function processReceipt() {
            if (!selectedFile) return;
            document.getElementById('scanOverlay').style.display = 'flex';
            
            const formData = new FormData();
            formData.append('image', selectedFile);
            formData.append('gemini_api_key', localStorage.getItem('kp_gemini_api_key') || '');

            fetch('/upload-receipt', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                body: formData
            })
            .then(async response => {
                document.getElementById('scanOverlay').style.display = 'none';
                if (!response.ok) { const errData = await response.json(); throw new Error(errData.message || 'Gagal scan.'); }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    itemsList = data.items.map(item => ({
                        name: item.name || '',
                        qty: Number(item.qty) || 1,
                        price: Number(item.price) || 0,
                        notes: item.notes || '',
                        category: (item.category === 'Jajan' || item.category === 'Groceries') ? item.category : 'Groceries'
                    }));
                    renderTable();
                    if (data.demo) showToast('Mode Demo! Set API Key untuk hasil asli.', 'warning');
                    else showToast('Scan berhasil!', 'success');
                } else { showToast(data.message || 'Gagal.', 'error'); }
            })
            .catch(error => { document.getElementById('scanOverlay').style.display = 'none'; showToast(error.message, 'error'); });
        }

        function renderTable() {
            const tableBody = document.getElementById('itemsTableBody');
            const emptyRow = document.getElementById('emptyStateRow');
            
            const existingRows = Array.from(tableBody.children).filter(r => r.id !== 'emptyStateRow');
            existingRows.forEach(r => r.remove());

            if (itemsList.length === 0) {
                emptyRow.style.display = 'table-row';
            } else {
                emptyRow.style.display = 'none';
                itemsList.forEach((item, index) => {
                    const tr = document.createElement('tr');
                    const cat = item.category || 'Groceries';
                    const catClass = cat === 'Jajan' ? 'cat-jajan' : 'cat-groceries';
                    tr.innerHTML = `
                        <td><input type="text" placeholder="Item Baru" value="${escapeHtml(item.name)}" onchange="updateItemField(${index}, 'name', this.value)" style="font-weight:600;"></td>
                        <td><input type="number" value="${item.qty}" onchange="updateItemField(${index}, 'qty', this.value)" style="text-align:center;"></td>
                        <td><input type="number" value="${item.price}" onchange="updateItemField(${index}, 'price', this.value)" style="font-weight:700;"></td>
                        <td style="min-width:110px;">
                            <button class="cat-toggle-btn ${catClass}" onclick="toggleCat(${index})">
                                ${cat === 'Groceries' ? '🛒 Groceries' : '🍬 Jajan'}
                            </button>
                        </td>
                        <td><input type="text" value="${escapeHtml(item.notes)}" onchange="updateItemField(${index}, 'notes', this.value)" style="font-size:0.85rem; color:#888;"></td>
                        <td style="text-align:center;"><button onclick="deleteRow(${index})" style="background:none; border:none; color:#e11d48; cursor:pointer;"><i class="fa-solid fa-trash-can"></i></button></td>
                    `;
                    tableBody.appendChild(tr);
                });
            }
            calculateTotals(); updateSendButtonState();
        }

        function escapeHtml(text) { return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;"); }

        function updateItemField(index, field, value) {
            if (field === 'qty') itemsList[index][field] = Math.max(1, parseInt(value) || 1);
            else if (field === 'price') itemsList[index][field] = Math.max(0, parseFloat(value) || 0);
            else itemsList[index][field] = value;
            calculateTotals();
        }

        function addNewRow() { itemsList.push({ name: '', qty: 1, price: 0, notes: '', category: 'Groceries' }); renderTable(); playPopSound(); }
        function deleteRow(index) { itemsList.splice(index, 1); renderTable(); playPopSound(); }

        function toggleCat(index) {
            const current = itemsList[index].category;
            const next = current === 'Groceries' ? 'Jajan' : 'Groceries';
            updateItemField(index, 'category', next);
            renderTable();
            playPopSound();
        }

        function calculateTotals() {
            let totalSpent = 0; let totalItems = 0;
            const catTotals = { Jajan: 0, Groceries: 0 };
            itemsList.forEach(item => {
                const itemTotal = item.qty * item.price;
                totalSpent += itemTotal;
                totalItems += item.qty;
                const cat = item.category === 'Jajan' ? 'Jajan' : 'Groceries';
                catTotals[cat] += itemTotal;
            });
            document.getElementById('totalSpentText').innerText = formatRupiah(totalSpent);
            document.getElementById('totalItemsText').innerText = `${totalItems} Item`;
            renderCategoryChart(catTotals);
        }

        function renderCategoryChart(catTotals) {
            const wrap = document.getElementById('categoryChartWrap');
            const empty = document.getElementById('categoryChartEmpty');
            const total = catTotals.Jajan + catTotals.Groceries;
            if (total === 0) {
                wrap.style.display = 'none';
                empty.style.display = 'block';
                if (categoryChartInstance) { categoryChartInstance.destroy(); categoryChartInstance = null; }
                return;
            }
            wrap.style.display = 'block';
            empty.style.display = 'none';
            const ctx = document.getElementById('categoryChart').getContext('2d');
            if (categoryChartInstance) categoryChartInstance.destroy();
            categoryChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Groceries', 'Jajan'],
                    datasets: [{
                        data: [catTotals.Groceries, catTotals.Jajan],
                        backgroundColor: [CATEGORY_COLORS.Groceries.bg, CATEGORY_COLORS.Jajan.bg],
                        borderColor: [CATEGORY_COLORS.Groceries.border, CATEGORY_COLORS.Jajan.border],
                        borderWidth: 2,
                        hoverOffset: 6,
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '58%',
                    animation: { duration: 600, easing: 'easeOutQuart' },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => ` ${formatRupiah(ctx.parsed)}`
                            }
                        }
                    }
                }
            });
            // Custom legend
            const legend = document.getElementById('categoryLegend');
            legend.innerHTML = '';
            [['Groceries','🛒'], ['Jajan','🍬']].forEach(([cat, emoji]) => {
                if (catTotals[cat] === 0) return;
                const pct = ((catTotals[cat] / total) * 100).toFixed(1);
                const row = document.createElement('div');
                row.style.cssText = 'display:flex; align-items:center; justify-content:space-between; gap:6px;';
                row.innerHTML = `
                    <span style="display:flex; align-items:center; gap:5px;">
                        <span style="width:10px; height:10px; border-radius:50%; background:${CATEGORY_COLORS[cat].border}; display:inline-block;"></span>
                        ${emoji} ${cat}
                    </span>
                    <span style="color:${CATEGORY_COLORS[cat].border}; font-weight:800;">${pct}% &middot; ${formatRupiah(catTotals[cat])}</span>
                `;
                legend.appendChild(row);
            });
        }
        function formatRupiah(number) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number); }

        function updateSendButtonState() {
            const scriptUrl = localStorage.getItem('kp_script_url') || '';
            const hasEnvScriptUrl = window.AppConfig && window.AppConfig.hasEnvScriptUrl;
            document.getElementById('btnSendToSpreadsheet').disabled = !((scriptUrl || hasEnvScriptUrl) && itemsList.length > 0);
        }

        function sendToSpreadsheet() {
            const scriptUrl = localStorage.getItem('kp_script_url') || '';
            const hasEnvScriptUrl = window.AppConfig && window.AppConfig.hasEnvScriptUrl;
            if (!scriptUrl && !hasEnvScriptUrl) { showToast('Set Google Apps Script URL di Pengaturan!', 'error'); return; }
            if (itemsList.length === 0) return;

            const sendBtn = document.getElementById('btnSendToSpreadsheet');
            sendBtn.disabled = true; sendBtn.innerHTML = `Mengirim... <i class="fa-solid fa-spinner fa-spin"></i>`;

            fetch('/log-spreadsheet', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                body: JSON.stringify({ script_url: scriptUrl, items: itemsList })
            })
            .then(async response => {
                sendBtn.disabled = false; sendBtn.innerHTML = `Kirim ke Google Sheets <i class="fa-solid fa-paper-plane" style="margin-left:8px;"></i>`;
                if (!response.ok) { const e = await response.json(); throw new Error(e.message || 'Gagal.'); }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast('Data berhasil dikirim ke Spreadsheet!', 'success');
                    itemsList = []; renderTable();
                } else { showToast(data.message || 'Gagal.', 'error'); }
            })
            .catch(error => { sendBtn.disabled = false; showToast(error.message, 'error'); });
        }

        function showToast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            if(!container) return;
            const toast = document.createElement('div');
            let bg = 'white'; let color = '#333'; let border = '#ddd';
            if (type === 'success') { bg = '#d1fae5'; color = '#065f46'; border = '#34d399'; }
            else if (type === 'error') { bg = '#ffe4e6'; color = '#9f1239'; border = '#f43f5e'; }
            
            toast.style.cssText = `background: ${bg}; color: ${color}; border: 1px solid ${border}; padding: 12px 20px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); font-weight: 600; font-family: 'Outfit'; animation: fadeUp 0.3s ease;`;
            toast.innerHTML = message;
            container.appendChild(toast);
            setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, 3000);
        }
    </script>
    <style>
        @keyframes fadeUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    </style>
</body>
</html>
