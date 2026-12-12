<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HomepageController;
use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\ReadinessController;
use App\Http\Controllers\CronController;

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

Route::get('/ready', ReadinessController::class);
Route::get('/cron/analytics-prune', [CronController::class, 'pruneAnalytics'])
    ->middleware('throttle:10,1');

// Public API routes
Route::prefix('v1')->group(function () {
    // Homepage content
    Route::get('/homepage', [HomepageController::class, 'index']);
    Route::post('/contact', [ContactMessageController::class, 'store'])
        ->middleware('throttle:3,1');
    Route::post('/analytics', [AnalyticsController::class, 'store'])
        ->middleware('throttle:60,1');
});
