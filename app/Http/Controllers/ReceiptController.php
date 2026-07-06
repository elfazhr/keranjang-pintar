<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReceiptController extends Controller
{
    /**
     * Handle the uploaded receipt image and extract items using Gemini API or mock data.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:10240', // max 10MB
        ]);

        $image = $request->file('image');
        $mimeType = $image->getMimeType();
        $base64Image = base64_encode(file_get_contents($image->getPathname()));

        // Get API key from request headers or body or env/config
        $apiKey = $request->input('gemini_api_key') ?: config('services.gemini.key') ?: env('GEMINI_API_KEY');

        if (!$apiKey) {
            // Demo Mode: Simulate a receipt extraction with cute Indonesian grocery items
            sleep(2); // Simulate processing time

            $mockItems = [
                [
                    'name' => 'Susu Kotak Ultra 1L',
                    'qty' => 2,
                    'price' => 18500,
                    'notes' => 'Rasa Cokelat kesukaan keluarga',
                    'category' => 'Groceries'
                ],
                [
                    'name' => 'Roti Tawar Kupas',
                    'qty' => 1,
                    'price' => 15000,
                    'notes' => 'Untuk sarapan pagi',
                    'category' => 'Groceries'
                ],
                [
                    'name' => 'Apel Fuji Segar',
                    'qty' => 5,
                    'price' => 45000,
                    'notes' => 'Manis dan renyah!',
                    'category' => 'Jajan'
                ],
                [
                    'name' => 'Sabun Mandi Cair Refill',
                    'qty' => 1,
                    'price' => 22000,
                    'notes' => 'Aroma Lavender',
                    'category' => 'Groceries'
                ]
            ];

            return response()->json([
                'success' => true,
                'demo' => true,
                'items' => $mockItems,
                'message' => 'Berhasil memproses gambar dalam Mode Demo (tanpa API Key).'
            ]);
        }

        // Try models in sequence as fallbacks.
        // Start with the fastest/highest-quota model, then fall back to premium models.
        // All current Gemini models support vision natively.
        // Note: Gemini 1.x, gemma-2, paligemma models have been shut down as of 2026.
        $models = [
            'gemini-2.5-flash',       // Fast, high free-tier quota, vision-capable
            'gemini-2.5-pro',         // Premium reasoning, vision-capable
            'gemini-3.5-flash',       // Frontier model, vision-capable
        ];

        $items = null;
        $usedModel = null;
        $errors = [];

        foreach ($models as $model) {
            try {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

                $prompt = "Analyze this receipt or grocery list. Extract all items listed, including their name, quantity, price, notes, and category.
Return ONLY a valid JSON array of objects, with no markdown styling, no code blocks, and no extra explanation.
Each object must have these exact keys: 'name', 'qty', 'price', 'notes', 'category'.
Rules:
1. 'name': The name of the item (string).
2. 'qty': The quantity bought (integer, defaults to 1 if not readable).
3. 'price': The unit price or total price of this item (number, defaults to 0 if not readable). Try to get the price of a single item, or total if unit is unclear.
4. 'notes': A short note (e.g. brand, color, pack size) or an empty string.
5. 'category': Classify the item as either 'Jajan' or 'Groceries'.
   - Use 'Groceries' for essential household monthly needs: staple foods (rice, oil, sugar, flour), dairy products, vegetables, fruits, cleaning supplies, toiletries, cooking ingredients, and similar household necessities.
   - Use 'Jajan' for snacks, treats, impulse buys, beverages for pleasure (soda, boba, coffee), fast food, candy, chips, ice cream, and similar non-essential or indulgent items.

Example JSON output structure:
[
  {\"name\": \"Susu Kotak\", \"qty\": 2, \"price\": 18500, \"notes\": \"Chocolate Flavor\", \"category\": \"Groceries\"},
  {\"name\": \"Chiki Balls\", \"qty\": 3, \"price\": 5000, \"notes\": \"Snack\", \"category\": \"Jajan\"}
]";

                $parts = [
                    ['text' => $prompt],
                    [
                        'inlineData' => [
                            'mimeType' => $mimeType,
                            'data' => $base64Image
                        ]
                    ]
                ];

                $payload = [
                    'contents' => [
                        [
                            'parts' => $parts
                        ]
                    ],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json'
                    ]
                ];

                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->post($url, $payload);

                if ($response->failed()) {
                    throw new \Exception("Model {$model} request failed: " . $response->body());
                }

                $result = $response->json();
                $textResponse = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

                // Clean up any markdown code blocks if the model ignored instructions
                $textResponse = trim($textResponse);
                if (strpos($textResponse, '```') === 0) {
                    $textResponse = preg_replace('/^```(?:json)?\s*/i', '', $textResponse);
                    $textResponse = preg_replace('/\s*```$/', '', $textResponse);
                }

                $decoded = json_decode(trim($textResponse), true);

                if (!is_array($decoded)) {
                    throw new \Exception("Failed to parse model {$model} response as JSON: " . $textResponse);
                }

                $items = $decoded;
                $usedModel = $model;
                break; // Break the loop on success

            } catch (\Exception $e) {
                $errors[] = $e->getMessage();
                Log::warning("Model {$model} failed: " . $e->getMessage());
                // Fall back to the next model
            }
        }

        if (is_null($items)) {
            Log::error('All receipt processing models failed: ' . implode(' | ', $errors));
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses gambar setelah mencoba semua model: ' . implode('; ', $errors)
            ], 500);
        }

        return response()->json([
            'success' => true,
            'demo' => false,
            'items' => $items,
            'model_used' => $usedModel,
            'message' => "Berhasil mengekstrak item dari gambar menggunakan AI ({$usedModel})!"
        ]);
    }

    /**
     * Proxy request to Google Apps Script Web App to log items to Spreadsheet.
     */
    public function logToSpreadsheet(Request $request)
    {
        if (!$request->has('script_url') || !$request->input('script_url')) {
            $defaultUrl = config('services.google.apps_script_url') ?: env('GOOGLE_APP_SCRIPT_URL') ?: env('GOOGLE_APP_SCRIPT_KEY');
            if ($defaultUrl) {
                $request->merge(['script_url' => $defaultUrl]);
            }
        }

        $request->validate([
            'script_url' => 'required|url',
            'items' => 'required|array',
            'items.*.name' => 'required|string',
            'items.*.qty' => 'required|numeric',
            'items.*.price' => 'required|numeric',
            'items.*.notes' => 'nullable|string',
            'items.*.category' => 'nullable|string|in:Jajan,Groceries',
        ]);

        $scriptUrl = $request->input('script_url');
        $items = $request->input('items');

        try {
            // Forward payload to Google Apps Script
            $response = Http::post($scriptUrl, [
                'items' => $items
            ]);

            // Note: Google Apps Script Web App execution often returns HTML or redirects (302).
            // Sometimes it returns a successful JSON or redirect. We'll handle it nicely.
            if ($response->status() >= 400) {
                throw new \Exception('Google Apps Script returned status code ' . $response->status());
            }

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengirim data ke Google Spreadsheet!'
            ]);

        } catch (\Exception $e) {
            Log::error('Error sending to Google Spreadsheet: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim ke Google Spreadsheet: ' . $e->getMessage()
            ], 500);
        }
    }
}
