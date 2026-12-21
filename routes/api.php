<?php

use App\Http\Controllers\Api\RpsApiController;
use Illuminate\Support\Facades\Route;

// Internal REST API — requires Bearer token
Route::prefix('v1')->group(function () {
    Route::get('/rps', [RpsApiController::class, 'rps'])
        ->middleware('api.token:rps:read')
        ->name('api.rps');

    Route::get('/stats', [RpsApiController::class, 'stats'])
        ->middleware('api.token:stats:read')
        ->name('api.stats');
});

// Legacy aliases
Route::get('/rps', [RpsApiController::class, 'rps'])->middleware('api.token:rps:read');
Route::get('/stats', [RpsApiController::class, 'stats'])->middleware('api.token:stats:read');
