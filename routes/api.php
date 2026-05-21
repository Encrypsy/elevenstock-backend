<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanTransaksiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/stock-chart', [StockMovementController::class, 'chart']);

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('kategori', KategoriController::class);
    Route::apiResource('gudang', GudangController::class);
    Route::apiResource('barang', BarangController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('barang-masuk', BarangMasukController::class)->only(['index', 'show', 'store']);
    Route::apiResource('barang-keluar', BarangKeluarController::class)->only(['index', 'show', 'store']);
    Route::apiResource('stock-movement', StockMovementController::class)->only(['index', 'show', 'store']);
    // Route::post('/stock-movements', [StockMovementController::class, 'stokMenipis']);
    Route::get('/stock-movements', [StockMovementController::class, 'index']);
    Route::get('laporan/transaksi', [LaporanTransaksiController::class, 'ringkasan']);
    Route::get('laporan/stok-menipis', [LaporanTransaksiController::class, 'stokMenipis']);
    Route::get('/reports', [ReportController::class, 'index']);
    Route::get('/activity-logs', [ActivityLogController::class, 'index']);
    Route::get('/me', function (Request $request) {
        return response()->json($request->user());
    });
    Route::get('/users', function () {
        return response()->json(\App\Models\User::all());
    });
});
