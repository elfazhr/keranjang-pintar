<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KeranjangPintar — Smart Receipt Scanner</title>
    <meta name="description" content="Scan struk belanja dengan AI, kelola pengeluaran, dan kirim otomatis ke Google Sheets. Gratis, cepat, dan mudah.">

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
            padding: 14px 28px;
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
        }
        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(197,173,237,0.5);
        }

        /* ── HERO ── */
        .hero {
            max-width: 900px;
            margin: 0 auto;
            padding: 80px 24px 60px;
            text-align: center;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(197,173,237,0.18);
            border: 1px solid rgba(197,173,237,0.4);
            color: #7060b0;
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 28px;
            letter-spacing: 0.5px;
        }
        .hero h1 {
            font-size: clamp(2.2rem, 6vw, 3.8rem);
            font-weight: 800;
            color: #3a3a5c;
            letter-spacing: -1px;
            line-height: 1.15;
            margin-bottom: 20px;
        }
        .hero h1 .grad {
            background: linear-gradient(135deg, #a48cd4, var(--c-pink1));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero p {
            font-size: 1.1rem;
            color: #7878a0;
            max-width: 580px;
            margin: 0 auto 40px;
            line-height: 1.7;
            font-weight: 500;
        }
        .hero-cta {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* ── FEATURES ── */
        .features-section {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px 80px;
        }
        .section-label {
            text-align: center;
            font-size: 0.8rem;
            font-weight: 800;
            color: #b0a0d0;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }
        .section-title {
            text-align: center;
            font-size: clamp(1.5rem, 4vw, 2.2rem);
            font-weight: 800;
            color: #3a3a5c;
            letter-spacing: -0.5px;
            margin-bottom: 48px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }
        .feature-card {
            padding: 28px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(197,173,237,0.25);
        }
        .feature-icon {
            width: 56px; height: 56px; border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: white;
            margin-bottom: 18px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }
        .feature-card h3 {
            font-size: 1.05rem;
            font-weight: 800;
            color: #3a3a5c;
            margin-bottom: 10px;
        }
        .feature-card p {
            font-size: 0.9rem;
            color: #8080a8;
            line-height: 1.65;
            font-weight: 500;
        }

        /* ── STEPS ── */
        .steps-section {
            max-width: 740px;
            margin: 0 auto;
            padding: 0 24px 80px;
        }
        .step-card {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 18px 22px;
            margin-bottom: 12px;
            background: rgba(197,173,237,0.1);
            border: 1px solid rgba(197,173,237,0.22);
            border-radius: 20px;
            transition: background 0.2s;
        }
        .step-card:hover { background: rgba(197,173,237,0.18); }
        .step-num {
            width: 40px; height: 40px; border-radius: 14px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-weight: 900; font-size: 1rem; color: white;
            box-shadow: 0 4px 12px rgba(197,173,237,0.4);
        }
        .step-card span { font-size: 0.92rem; color: #4a4a6a; font-weight: 600; line-height: 1.5; }
        .step-card strong { color: #3a3a5c; }

        /* ── FOOTER ── */
        .footer {
            text-align: center;
            padding: 28px 24px;
            font-size: 0.82rem;
            color: #b0a0d0;
            font-weight: 600;
            border-top: 1px solid rgba(197,173,237,0.2);
        }

        @media (max-width: 640px) {
            .glass-nav { padding: 12px 18px; }
            .hero { padding: 60px 18px 40px; }
            .hero-cta a { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <!-- AURORA -->
    <div class="aurora-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- NAV -->
    <nav class="glass-nav">
        <a href="/" class="brand">
            <div class="brand-icon">K</div>
            <span class="brand-name">Keranjang<span>Pintar</span></span>
        </a>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="action-btn">
                        <i class="fa-solid fa-gauge-high"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="glass-btn">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="action-btn">
                            Daftar Gratis <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-badge">
            <i class="fa-solid fa-robot" style="color:var(--c-purp);"></i>
            Didukung Gemini AI &bull; Gratis
        </div>
        <h1>Scan Struk Belanja,<br><span class="grad">Otomatis ke Sheets</span></h1>
        <p>Upload foto struk belanja, biarkan AI membaca &amp; mengkategorikan setiap item, lalu kirim langsung ke Google Spreadsheet milikmu.</p>
        <div class="hero-cta">
            @auth
                <a href="{{ url('/dashboard') }}" class="action-btn" style="font-size:1.05rem; padding:16px 32px;">
                    <i class="fa-solid fa-gauge-high"></i> Buka Dashboard
                </a>
            @else
                <a href="{{ route('register') }}" class="action-btn" style="font-size:1.05rem; padding:16px 32px;">
                    <i class="fa-solid fa-rocket"></i> Mulai Sekarang — Gratis
                </a>
                <a href="{{ route('login') }}" class="glass-btn" style="padding:16px 28px; font-size:1.05rem;">
                    Sudah punya akun? Masuk
                </a>
            @endauth
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features-section">
        <p class="section-label"><i class="fa-solid fa-sparkles"></i> Fitur Unggulan</p>
        <h2 class="section-title">Semua yang kamu butuhkan</h2>
        <div class="features-grid">

            <div class="feature-card glass-panel">
                <div class="feature-icon" style="background: linear-gradient(135deg, var(--c-purp), var(--c-pink1));">
                    <i class="fa-solid fa-camera"></i>
                </div>
                <h3>Scan Struk Instan</h3>
                <p>Upload foto struk dari galeri atau kamera. AI kami membaca semua item beserta harga dalam hitungan detik.</p>
            </div>

            <div class="feature-card glass-panel">
                <div class="feature-icon" style="background: linear-gradient(135deg, var(--c-blue1), var(--c-blue2));">
                    <i class="fa-brands fa-google-drive"></i>
                </div>
                <h3>Kirim ke Google Sheets</h3>
                <p>Data belanja langsung terkirim ke Spreadsheet kamu dengan format rapi: tanggal, nama barang, qty, harga, dan kategori.</p>
            </div>

            <div class="feature-card glass-panel">
                <div class="feature-icon" style="background: linear-gradient(135deg, var(--c-pink2), var(--c-pink1));">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <h3>Kategori Otomatis</h3>
                <p>AI mengklasifikasikan setiap item sebagai <strong>Groceries</strong> atau <strong>Jajan</strong> secara otomatis. Kamu bisa edit kapan saja.</p>
            </div>

            <div class="feature-card glass-panel">
                <div class="feature-icon" style="background: linear-gradient(135deg, #a8d8a8, #5cb85c);">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <h3>Analitik Pengeluaran</h3>
                <p>Pantau total belanja, breakdown per kategori, dan tren bulanan langsung dari dashboard yang intuitif.</p>
            </div>

            <div class="feature-card glass-panel">
                <div class="feature-icon" style="background: linear-gradient(135deg, #ffd6a5, #ffb347);">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3>Edit Sebelum Kirim</h3>
                <p>Cek dan koreksi hasil scan sebelum dikirim. Tambah, hapus, atau ubah item dengan mudah di tabel interaktif.</p>
            </div>

            <div class="feature-card glass-panel">
                <div class="feature-icon" style="background: linear-gradient(135deg, var(--c-purp), var(--c-blue2));">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3>Privasi Terjaga</h3>
                <p>API Key disimpan hanya di browser kamu (localStorage). Tidak ada data sensitif yang kami simpan di server.</p>
            </div>

        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="steps-section">
        <p class="section-label"><i class="fa-solid fa-list-ol"></i> Cara Kerja</p>
        <h2 class="section-title" style="margin-bottom:32px;">3 langkah mudah</h2>

        <div class="step-card">
            <div class="step-num" style="background: linear-gradient(135deg, var(--c-purp), var(--c-pink1));">1</div>
            <span>Upload foto struk belanja dari <strong>galeri</strong> atau <strong>kamera</strong> HP kamu.</span>
        </div>
        <div class="step-card">
            <div class="step-num" style="background: linear-gradient(135deg, var(--c-purp), var(--c-pink1));">2</div>
            <span>Tekan <strong>Scan AI Sekarang</strong> — Gemini AI membaca semua item, qty, harga &amp; kategori secara otomatis.</span>
        </div>
        <div class="step-card">
            <div class="step-num" style="background: linear-gradient(135deg, var(--c-blue1), var(--c-blue2));">3</div>
            <span>Review hasil, lalu tekan <strong>Kirim ke Google Sheets</strong> — data langsung masuk ke spreadsheet-mu!</span>
        </div>

        <div style="text-align:center; margin-top:40px;">
            @auth
                <a href="{{ url('/dashboard') }}" class="action-btn" style="font-size:1rem; padding:16px 36px;">
                    <i class="fa-solid fa-gauge-high"></i> Buka Dashboard
                </a>
            @else
                <a href="{{ route('register') }}" class="action-btn" style="font-size:1rem; padding:16px 36px;">
                    <i class="fa-solid fa-rocket"></i> Coba Sekarang — Gratis
                </a>
            @endauth
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>Made with <i class="fa-solid fa-heart" style="color:var(--c-pink1);"></i> · KeranjangPintar &copy; {{ date('Y') }}</p>
    </footer>

</body>
</html>
