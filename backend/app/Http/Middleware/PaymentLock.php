<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Auth;

class PaymentLock
{
    public function handle(Request $request, Closure $next)
    {
        // Skip if not authenticated or not accessing admin panel
        if (!Auth::check() || !$request->is('admin*')) {
             // \Illuminate\Support\Facades\Log::info('PaymentLock: Not authenticated or not admin route');
            return $next($request);
        }

        $user = Auth::user();
        \Illuminate\Support\Facades\Log::info("PaymentLock: User {$user->email} Role: {$user->role}");

        // Super Admin is never locked
        if ($user->role === 'super_admin') {
            \Illuminate\Support\Facades\Log::info('PaymentLock: Super Admin allowed');
            return $next($request);
        }

        // Check if lock is active
        $settings = SiteSetting::first();
        if ($settings && $settings->payment_lock_status) {
            // If already on the lock screen, allow it
            if ($request->routeIs('admin.payment-locked')) {
                return $next($request);
            }
            
            // Redirect to lock screen
            return redirect()->route('admin.payment-locked');
        }

        return $next($request);
    }
}
