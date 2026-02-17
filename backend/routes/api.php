<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Breaking News API
Route::get('/breaking-news', function () {
    return \App\Models\BreakingNews::active()->get(['id', 'title', 'url']);
});

Route::get('/static-pages/{slug}', function ($slug) {
    return \App\Models\StaticPage::where('slug', $slug)->where('is_active', true)->firstOrFail();
});

Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);

Route::post('/mothership/activate', [App\Http\Controllers\MothershipController::class, 'activate']);

Route::post('/upload-edition', [App\Http\Controllers\EditionController::class, 'store']);
Route::get('/edition/{date}', [App\Http\Controllers\EditionController::class, 'show']);



Route::get('/latest-edition', [App\Http\Controllers\EditionController::class, 'latest']);

Route::get('/editions/dates', [App\Http\Controllers\EditionController::class, 'getAvailableDates']);

Route::get('/editions/regions', [App\Http\Controllers\EditionController::class, 'getAvailableRegions']);

Route::post('/leads', [App\Http\Controllers\LeadController::class, 'store']);

Route::get('/settings', [App\Http\Controllers\SiteSettingController::class, 'index']);

Route::get('/home-grid', [App\Http\Controllers\EditionController::class, 'getHomeGrid']);
Route::get('/search', [App\Http\Controllers\EditionController::class, 'search']);

Route::post('/clips/crop', [App\Http\Controllers\Api\ClipController::class, 'crop']);
Route::post('/free-crop', [App\Http\Controllers\Api\FreeCropController::class, 'store']); // New Isolated Endpoint
Route::get('/clips/{id}', [App\Http\Controllers\Api\ClipController::class, 'show']);

Route::get('/ads/{zone}', [App\Http\Controllers\Api\AdController::class, 'index']);
Route::post('/ads/{id}/click', [App\Http\Controllers\Api\AdController::class, 'click']);

// Subscription Routes
Route::get('/plans', [App\Http\Controllers\SubscriptionController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/subscribe/initiate', [App\Http\Controllers\SubscriptionController::class, 'initiate']);
    Route::post('/subscribe/verify', [App\Http\Controllers\SubscriptionController::class, 'verify']);
    Route::get('/subscription/status', function (Request $request) {
        $settings = \App\Models\SiteSetting::first();
        if ($settings && !$settings->enable_plans) {
            return response()->json(['active' => true, 'subscription' => null, 'message' => 'Plans disabled']);
        }
        
        $sub = \App\Models\Subscription::where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->first();
        return response()->json(['active' => !!$sub, 'subscription' => $sub]);
    });
});
