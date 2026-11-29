<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardLiveController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Dashboard Live API (Real-time Updates)
|--------------------------------------------------------------------------
| Rate Limited: 60 requests per minute per user
| Auth: Sanctum token required
*/

Route::middleware(['auth:sanctum', 'throttle:60,1'])
    ->prefix('dashboard')
    ->group(function () {

        // Live statistics for dashboard polling
        Route::get('/live-stats', [DashboardLiveController::class, 'getLiveStats'])
            ->name('api.dashboard.live-stats');

        // Client details for dashboard
        Route::get('/client/{id}', [DashboardLiveController::class, 'getClientDetails'])
            ->name('api.dashboard.client-details');
    });

