<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestEmailController;

Route::get('/', function () {
    return view('home');
});

// Test email route (remove in production or protect with authentication)
Route::get('/test-email', [TestEmailController::class, 'sendTestEmail']);
Route::post('/test-email', [TestEmailController::class, 'sendTestEmail']);
