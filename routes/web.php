<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('dashboard');
});

Route::post('/upload-receipt', [ReceiptController::class, 'upload'])->name('upload.receipt');
Route::post('/log-to-spreadsheet', [ReceiptController::class, 'logToSpreadsheet'])->name('log.spreadsheet');

// Analytics Dashboard Routes
Route::get('/analytics', [DashboardController::class, 'index'])->name('analytics');
Route::post('/fetch-sheet-names', [DashboardController::class, 'fetchSheetNames'])->name('fetch.sheet.names');
Route::post('/fetch-sheet-data', [DashboardController::class, 'fetchSheetData'])->name('fetch.sheet.data');

