<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TripRequestController;
use App\Http\Controllers\TripDashboardController;

// Home -> redirect to list
Route::get('/', function () {
    return redirect()->route('trip-requests.index');
});

// Dashboard
Route::get('/trip-dashboard', [TripDashboardController::class, 'index'])
    ->name('trip-dashboard');

// Export Excel
Route::get('/trip-requests/export-excel', [TripRequestController::class, 'exportExcel'])
    ->name('trip-requests.export-excel');

// Export PDF
Route::get('/trip-requests/export-pdf', [TripRequestController::class, 'exportPdf'])
    ->name('trip-requests.export-pdf');

// CRUD routes for trip requests
Route::resource('trip-requests', TripRequestController::class);





Route::get('/test-telegram', function () {
    \App\Services\TelegramService::send("✅ Telegram bot is working!");
    return 'Message sent!';
});
