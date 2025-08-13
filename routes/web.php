<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataGeneratorController;

Route::get('/', [DataGeneratorController::class, 'index']);
Route::get('/api/stats', [DataGeneratorController::class, 'stats']);
Route::get('/api/sample-data', [DataGeneratorController::class, 'sampleData']);

// Product Analytics Routes (Raw SQL)
Route::prefix('api/analytics')->group(function () {
    Route::get('/product/{productId}/summary', [App\Http\Controllers\ProductAnalyticsController::class, 'getProductSummary']);
    Route::get('/product/orders-per-user', [App\Http\Controllers\ProductAnalyticsController::class, 'getOrderCountPerUser']);
    Route::get('/product/top-customers', [App\Http\Controllers\ProductAnalyticsController::class, 'getTopCustomers']);
});

// Product Analytics Routes (ORM)
Route::prefix('api/analytics-orm')->group(function () {
    Route::get('/product/{productId}/summary', [App\Http\Controllers\ProductAnalyticsORMController::class, 'getProductSummary']);
    Route::get('/product/orders-per-user', [App\Http\Controllers\ProductAnalyticsORMController::class, 'getOrderCountPerUser']);
    Route::get('/product/top-customers', [App\Http\Controllers\ProductAnalyticsORMController::class, 'getTopCustomers']);
    Route::get('/product/customer-history', [App\Http\Controllers\ProductAnalyticsORMController::class, 'getCustomerPurchaseHistory']);
});
