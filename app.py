import base64
import hmac
import json
import logging
import os
import re
import secrets
import time
from urllib.parse import urlparse

import requests
from dotenv import load_dotenv
from flask import Flask, jsonify, render_template, request, send_from_directory, session

load_dotenv()

app = Flask(__name__)
app.config["SECRET_KEY"] = os.getenv("SECRET_KEY") or os.getenv("APP_KEY") or secrets.token_hex(32)
app.config["MAX_CONTENT_LENGTH"] = 10 * 1024 * 1024  # 10 MB upload limit
app.config["SESSION_COOKIE_HTTPONLY"] = True
app.config["SESSION_COOKIE_SAMESITE"] = "Lax"

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger("keranjang-pintar")

ALLOWED_IMAGE_MIMES = {
    "image/jpeg",
    "image/jpg",
    "image/png",
    "image/webp",
    "image/gif",
    "image/heic",
    "image/heif",
}

GEMINI_MODELS = [
    "gemini-2.5-flash",   # Fast, high free-tier quota, vision-capable
    "gemini-2.5-pro",     # Premium reasoning, vision-capable
    "gemini-3.5-flash",   # Frontier model, vision-capable
]

DEMO_ITEMS = [
    {
        "name": "Susu Kotak Ultra 1L",
        "qty": 2,
        "price": 18500,
        "notes": "Rasa Cokelat kesukaan keluarga",
        "category": "Groceries",
    },
    {
        "name": "Roti Tawar Kupas",
        "qty": 1,
        "price": 15000,
        "notes": "Untuk sarapan pagi",
        "category": "Groceries",
    },
    {
        "name": "Apel Fuji Segar",
        "qty": 5,
        "price": 45000,
        "notes": "Manis dan renyah!",
        "category": "Jajan",
    },
    {
        "name": "Sabun Mandi Cair Refill",
        "qty": 1,
        "price": 22000,
        "notes": "Aroma Lavender",
        "category": "Groceries",
    },
]

RECEIPT_PROMPT = """Analyze this receipt or grocery list. Extract all items listed, including their name, quantity, price, notes, and category.
Return ONLY a valid JSON array of objects, with no markdown styling, no code blocks, and no extra explanation.
Each object must have these exact keys: 'name', 'qty', 'price', 'notes', 'category'.
Rules:
1. 'name': The name of the item (string).
2. 'qty': The quantity bought (integer, defaults to 1 if not readable).
3. 'price': The unit price or total price of this item (number, defaults to 0 if not readable). Try to get the price of a single item, or total if unit is unclear.
4. 'notes': A short note (e.g. brand, color, pack size) or an empty string.
5. 'category': Classify the item as either 'Jajan' or 'Groceries'.
   - Use 'Groceries' for essential household monthly needs: staple foods (rice, oil, sugar, flour), dairy products, vegetables, fruits, cleaning supplies, toiletries, cooking ingredients, and similar household necessities.
   - Use 'Jajan' for snacks, treats, dinner, impulse buys, beverages for pleasure (soda, boba, coffee), fast food, candy, chips, ice cream, and similar non-essential or indulgent items.

Example JSON output structure:
[
  {"name": "Susu Kotak", "qty": 2, "price": 18500, "notes": "Chocolate Flavor", "category": "Groceries"},
  {"name": "Americano", "qty": 1, "price": 15000, "notes": "Starbucks", "category": "Jajan"}
]"""


def get_env_gemini_key() -> str:
    return (os.getenv("GEMINI_API_KEY") or "").strip()


def get_env_script_url() -> str:
    return (
        os.getenv("GOOGLE_APP_SCRIPT_URL")
        or os.getenv("GOOGLE_APP_SCRIPT_KEY")
        or ""
    ).strip()


def is_valid_url(url: str) -> bool:
    if not url or not isinstance(url, str):
        return False
    parsed = urlparse(url)
    return parsed.scheme in ("http", "https") and bool(parsed.netloc)


def get_csrf_token() -> str:
    token = session.get("csrf_token")
    if not token:
        token = secrets.token_urlsafe(32)
        session["csrf_token"] = token
    return token


def verify_csrf() -> bool:
    """Validate X-CSRF-TOKEN header against session token when session cookie is present."""
    sent = request.headers.get("X-CSRF-TOKEN", "")
    expected = session.get("csrf_token", "")
    if not expected or not sent:
        return False
    return hmac.compare_digest(sent, expected)


@app.context_processor
def inject_template_helpers():
    return {
        "csrf_token": get_csrf_token,
        "has_env_gemini_key": bool(get_env_gemini_key()),
        "has_env_script_url": bool(get_env_script_url()),
    }


@app.after_request
def add_security_and_cache_headers(response):
    # Encourage fast caching for static assets
    if request.path.startswith("/static/") or request.path == "/favicon.ico":
        response.headers.setdefault("Cache-Control", "public, max-age=604800, immutable")
    response.headers.setdefault("X-Content-Type-Options", "nosniff")
    return response


@app.route("/favicon.ico")
def favicon():
    return send_from_directory(
        os.path.join(app.root_path, "static"),
        "favicon.ico",
        mimetype="image/vnd.microsoft.icon",
    )


# ---------------------------------------------------------------------------
# Pages
# ---------------------------------------------------------------------------

@app.route("/")
def index():
    return render_template("dashboard.html")


@app.route("/analytics")
def analytics():
    return render_template("analytics.html")


# ---------------------------------------------------------------------------
# Receipt API (migrated from ReceiptController)
# ---------------------------------------------------------------------------

@app.route("/upload-receipt", methods=["POST"])
def upload_receipt():
    if "image" not in request.files:
        return jsonify({"success": False, "message": "Gambar struk wajib diunggah."}), 422

    image = request.files["image"]
    if not image or not image.filename:
        return jsonify({"success": False, "message": "File gambar tidak valid."}), 422

    mime_type = (image.mimetype or "").lower()
    if not mime_type.startswith("image/") and mime_type not in ALLOWED_IMAGE_MIMES:
        return jsonify({"success": False, "message": "File yang diunggah harus berupa gambar."}), 422

    raw_bytes = image.read()
    if not raw_bytes:
        return jsonify({"success": False, "message": "File gambar kosong."}), 422

    if len(raw_bytes) > 10 * 1024 * 1024:
        return jsonify({"success": False, "message": "Ukuran gambar maksimal 10MB."}), 422

    api_key = (request.form.get("gemini_api_key") or "").strip() or get_env_gemini_key()

    if not api_key:
        time.sleep(0.6)  # Brief simulated processing delay (lighter than 2s for mobile UX)
        return jsonify({
            "success": True,
            "demo": True,
            "items": DEMO_ITEMS,
            "message": "Berhasil memproses gambar dalam Mode Demo (tanpa API Key).",
        })

    base64_image = base64.b64encode(raw_bytes).decode("utf-8")
    payload = {
        "contents": [
            {
                "parts": [
                    {"text": RECEIPT_PROMPT},
                    {
                        "inlineData": {
                            "mimeType": mime_type or "image/jpeg",
                            "data": base64_image,
                        }
                    },
                ]
            }
        ],
        "generationConfig": {
            "responseMimeType": "application/json",
        },
    }

    items = None
    used_model = None
    errors = []

    for model in GEMINI_MODELS:
        try:
            url = f"https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent?key={api_key}"
            resp = requests.post(
                url,
                headers={"Content-Type": "application/json"},
                json=payload,
                timeout=60,
            )

            if not resp.ok:
                raise RuntimeError(f"Model {model} request failed: {resp.text}")

            result = resp.json()
            text_response = (
                result.get("candidates", [{}])[0]
                .get("content", {})
                .get("parts", [{}])[0]
                .get("text", "")
            )

            text_response = text_response.strip()
            if text_response.startswith("```"):
                text_response = re.sub(r"^```(?:json)?\s*", "", text_response, flags=re.IGNORECASE)
                text_response = re.sub(r"\s*```$", "", text_response)

            decoded = json.loads(text_response.strip())
            if not isinstance(decoded, list):
                raise ValueError(f"Failed to parse model {model} response as JSON array: {text_response}")

            items = decoded
            used_model = model
            break

        except Exception as exc:
            msg = str(exc)
            errors.append(msg)
            logger.warning("Model %s failed: %s", model, msg)

    if items is None:
        logger.error("All receipt processing models failed: %s", " | ".join(errors))
        return jsonify({
            "success": False,
            "message": f"Gagal memproses gambar setelah mencoba semua model: {'; '.join(errors)}",
        }), 500

    return jsonify({
        "success": True,
        "demo": False,
        "items": items,
        "model_used": used_model,
        "message": f"Berhasil mengekstrak item dari gambar menggunakan AI ({used_model})!",
    })


@app.route("/log-to-spreadsheet", methods=["POST"])
@app.route("/log-spreadsheet", methods=["POST"])
def log_to_spreadsheet():
    data = request.get_json(silent=True) or {}
    script_url = (data.get("script_url") or "").strip() or get_env_script_url()
    items = data.get("items")

    if not is_valid_url(script_url):
        return jsonify({"success": False, "message": "URL Google Apps Script tidak valid atau kosong."}), 422

    if not isinstance(items, list) or len(items) == 0:
        return jsonify({"success": False, "message": "Daftar item wajib diisi."}), 422

    validated_items = []
    for idx, item in enumerate(items):
        if not isinstance(item, dict):
            return jsonify({"success": False, "message": f"Item ke-{idx + 1} tidak valid."}), 422
        name = item.get("name")
        qty = item.get("qty")
        price = item.get("price")
        notes = item.get("notes")
        category = item.get("category")

        if not isinstance(name, str) or not name.strip():
            return jsonify({"success": False, "message": f"Nama item ke-{idx + 1} wajib diisi."}), 422
        try:
            qty_num = float(qty)
            price_num = float(price)
        except (TypeError, ValueError):
            return jsonify({"success": False, "message": f"Qty/Harga item ke-{idx + 1} harus berupa angka."}), 422

        if category is not None and category not in ("Jajan", "Groceries"):
            return jsonify({"success": False, "message": f"Kategori item ke-{idx + 1} harus 'Jajan' atau 'Groceries'."}), 422

        validated_items.append({
            "name": name,
            "qty": qty_num,
            "price": price_num,
            "notes": "" if notes is None else str(notes),
            "category": category or "Groceries",
        })

    try:
        resp = requests.post(
            script_url,
            json={"items": validated_items},
            timeout=30,
            allow_redirects=True,
        )
        if resp.status_code >= 400:
            raise RuntimeError(f"Google Apps Script returned status code {resp.status_code}")

        return jsonify({
            "success": True,
            "message": "Berhasil mengirim data ke Google Spreadsheet!",
        })
    except Exception as exc:
        logger.error("Error sending to Google Spreadsheet: %s", exc)
        return jsonify({
            "success": False,
            "message": f"Gagal mengirim ke Google Spreadsheet: {exc}",
        }), 500


# ---------------------------------------------------------------------------
# Analytics API (migrated from DashboardController)
# ---------------------------------------------------------------------------

@app.route("/fetch-sheet-names", methods=["POST"])
def fetch_sheet_names():
    data = request.get_json(silent=True) or {}
    script_url = (data.get("script_url") or "").strip() or get_env_script_url()

    if not is_valid_url(script_url):
        return jsonify({"success": False, "message": "URL Google Apps Script tidak valid atau kosong."}), 422

    try:
        resp = requests.get(
            script_url,
            params={"action": "getSheetNames"},
            timeout=30,
            allow_redirects=True,
        )
        if not resp.ok:
            raise RuntimeError(f"Google Apps Script returned status code {resp.status_code}")

        payload = resp.json()
        return jsonify({
            "success": True,
            "sheets": payload.get("sheets", []),
        })
    except Exception as exc:
        logger.error("Error fetching sheet names: %s", exc)
        return jsonify({
            "success": False,
            "message": f"Gagal mengambil daftar sheet: {exc}",
        }), 500


@app.route("/fetch-sheet-data", methods=["POST"])
def fetch_sheet_data():
    data = request.get_json(silent=True) or {}
    script_url = (data.get("script_url") or "").strip() or get_env_script_url()
    sheet_name = data.get("sheet_name")

    if not is_valid_url(script_url):
        return jsonify({"success": False, "message": "URL Google Apps Script tidak valid atau kosong."}), 422

    try:
        params = {"action": "getData"}
        if sheet_name:
            params["sheet"] = sheet_name

        resp = requests.get(
            script_url,
            params=params,
            timeout=30,
            allow_redirects=True,
        )
        if not resp.ok:
            raise RuntimeError(f"Google Apps Script returned status code {resp.status_code}")

        payload = resp.json()
        return jsonify({
            "success": True,
            "sheetName": payload.get("sheetName") or sheet_name or "Unknown",
            "data": payload.get("data", []),
        })
    except Exception as exc:
        logger.error("Error fetching sheet data: %s", exc)
        return jsonify({
            "success": False,
            "message": f"Gagal mengambil data sheet: {exc}",
        }), 500


@app.errorhandler(413)
def file_too_large(_err):
    return jsonify({"success": False, "message": "Ukuran gambar maksimal 10MB."}), 413


if __name__ == "__main__":
    debug_mode = os.getenv("FLASK_DEBUG", "false").lower() == "true"
    port = int(os.getenv("PORT", "5000"))
    app.run(host="0.0.0.0", port=port, debug=debug_mode)
