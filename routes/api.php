<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Route khusus untuk dikonsumsi app Flutter (JSON, auth pakai Sanctum
| Bearer token -- terpisah dari routes/web.php yang pakai session/Blade
| untuk web app. Keduanya jalan berdampingan, tidak saling mengganggu.
|
*/

// --- Publik (tidak perlu login) ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// --- Perlu login (kirim header: Authorization: Bearer <token>) ---
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});