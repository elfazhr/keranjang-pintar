<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Show the analytics dashboard page.
     */
    public function index()
    {
        return view('analytics');
    }

    /**
     * Proxy request to Google Apps Script to fetch sheet names.
     */
    public function fetchSheetNames(Request $request)
    {
        if (!$request->has('script_url') || !$request->input('script_url')) {
            $defaultUrl = config('services.google.apps_script_url') ?: env('GOOGLE_APP_SCRIPT_URL') ?: env('GOOGLE_APP_SCRIPT_KEY');
            if ($defaultUrl) {
                $request->merge(['script_url' => $defaultUrl]);
            }
        }

        $request->validate([
            'script_url' => 'required|url',
        ]);

        $scriptUrl = $request->input('script_url');

        try {
            $response = Http::get($scriptUrl, [
                'action' => 'getSheetNames',
            ]);

            if ($response->failed()) {
                throw new \Exception('Google Apps Script returned status code ' . $response->status());
            }

            $data = $response->json();

            return response()->json([
                'success' => true,
                'sheets' => $data['sheets'] ?? [],
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching sheet names: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar sheet: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Proxy request to Google Apps Script to fetch data from a specific sheet.
     */
    public function fetchSheetData(Request $request)
    {
        if (!$request->has('script_url') || !$request->input('script_url')) {
            $defaultUrl = config('services.google.apps_script_url') ?: env('GOOGLE_APP_SCRIPT_URL') ?: env('GOOGLE_APP_SCRIPT_KEY');
            if ($defaultUrl) {
                $request->merge(['script_url' => $defaultUrl]);
            }
        }

        $request->validate([
            'script_url' => 'required|url',
            'sheet_name' => 'nullable|string',
        ]);

        $scriptUrl = $request->input('script_url');
        $sheetName = $request->input('sheet_name');

        try {
            $params = ['action' => 'getData'];
            if ($sheetName) {
                $params['sheet'] = $sheetName;
            }

            $response = Http::get($scriptUrl, $params);

            if ($response->failed()) {
                throw new \Exception('Google Apps Script returned status code ' . $response->status());
            }

            $data = $response->json();

            return response()->json([
                'success' => true,
                'sheetName' => $data['sheetName'] ?? $sheetName ?? 'Unknown',
                'data' => $data['data'] ?? [],
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching sheet data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data sheet: ' . $e->getMessage(),
            ], 500);
        }
    }
}
