# KeranjangPintar (Flask)

Migrated from the Laravel project (`keranjang-pintar`) to **Python Flask**, with **mobile performance optimizations** for Android and iOS Safari.

## What Changed

### Backend (Laravel → Flask)
- Ported all routes & controllers (`ReceiptController`, `DashboardController`) into [`app.py`](app.py):
  - `GET /` → Dashboard / Smart Receipt Scanner (`templates/dashboard.html`)
  - `GET /analytics` → Monthly Spending Analytics (`templates/analytics.html`)
  - `POST /upload-receipt` → Gemini Vision receipt extraction with multi-model fallback (`gemini-2.5-flash` → `gemini-2.5-pro` → `gemini-3.5-flash`) and Demo Mode
  - `POST /log-to-spreadsheet` (and alias `POST /log-spreadsheet`) → Google Apps Script proxy
  - `POST /fetch-sheet-names` → Google Apps Script proxy
  - `POST /fetch-sheet-data` → Google Apps Script proxy
- Replaced `vercel-php@0.7.3` with `@vercel/python` in [`vercel.json`](vercel.json) for faster serverless cold starts.

### Frontend Mobile Optimizations (iOS & Android)
The original Blade templates had animated full-screen `filter: blur(90px)` blobs stacked under `backdrop-filter: blur(16–24px)` cards, which causes severe lag, heat, and stuttering on iOS Safari and Android browsers. Both templates were optimized while preserving the exact pastel glass aesthetic:
- Replaced animated `filter: blur(90px)` blobs with lightweight static `radial-gradient` aurora backgrounds (zero per-frame GPU repainting).
- Removed heavy `backdrop-filter: blur(...)` stacks on cards, navbars, and modals, replacing them with crisp semi-transparent frosted surfaces.
- Reduced oversized `box-shadow` spreads and avoided animating `box-shadow` on hover/tap.
- Added `touch-action: manipulation`, `-webkit-tap-highlight-color: transparent`, and `@media (prefers-reduced-motion: reduce)`.
- Added `defer` to external chart/confetti scripts so the page paints faster.
- Fixed the `/log-spreadsheet` route mismatch (also aliased on the backend).

## Run Locally

```bash
python -m venv .venv
.venv\Scripts\activate      # Windows
pip install -r requirements.txt
copy .env.example .env      # Fill in GEMINI_API_KEY & GOOGLE_APP_SCRIPT_URL (optional)
python app.py
```

Open `http://127.0.0.1:5000` (and `/analytics`).

## Deploy to Vercel

1. Push `keranjang-pintar-flask` to a Git repo or run `vercel` inside this folder.
2. Set environment variables in Vercel Project Settings:
   - `SECRET_KEY`
   - `GEMINI_API_KEY` (optional)
   - `GOOGLE_APP_SCRIPT_URL` (optional)
