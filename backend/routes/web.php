<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Short URL Route for Free Clips
Route::get('/s/{filename}', [App\Http\Controllers\Api\FreeCropController::class, 'serveShortUrl']);

// Print ID Card Route
Route::get('/admin/users/{user}/print-id', function (\App\Models\User $user) {
    if (auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->id === $user->id)) {
        return view('print-id-card', ['user' => $user]);
    }
    abort(403);
})->name('admin.users.print-id');

Route::get('/admin/payment-locked', function () {
    $settings = \App\Models\SiteSetting::first();
    // Use the settings message, or a default fallback if null
    $message = $settings->payment_lock_message ?? 'Your subscription has ended. Please contact support.';
    return view('payment-locked', [
        'message' => $message,
        'qr_code' => $settings->payment_qr_code,
        'upi_id' => $settings->upi_id,
    ]);
})->name('admin.payment-locked')->middleware('auth');
