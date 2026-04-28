<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SensorController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sinilah Anda dapat mendaftarkan rute API untuk aplikasi Anda.
| Rute-rute ini dimuat oleh RouteServiceProvider dan semuanya akan 
| dimasukkan ke dalam grup middleware "api".
|
| Catatan: Semua rute di file ini otomatis memiliki awalan "/api" di URL-nya.
| Contoh: Route::post('/sensor-data') akan diakses lewat http://IP-KAMU:8000/api/sensor-data
|
*/

// Rute bawaan Laravel untuk mengambil data user (Bisa dibiarkan saja)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// --- RUTE UNTUK ESP32 IOT ---
// Menerima data sensor (Suhu, Kelembaban, Tanah, pH, Cahaya)
Route::post('/sensor-data', [SensorController::class, 'store']);