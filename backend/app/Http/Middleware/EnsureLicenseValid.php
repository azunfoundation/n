<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EnsureLicenseValid
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Locate License File
        $licensePath = storage_path('app/license.json');
        $keyPath = storage_path('app/mothership.public.key');

        if (!file_exists($licensePath) || !file_exists($keyPath)) {
             // In production, redirect to install. For now, abort.
            return response()->json(['error' => 'License Not Installed or Public Key Missing'], 503);
        }

        // 2. Read Data
        $data = json_decode(file_get_contents($licensePath), true);
        if (!$data || !isset($data['payload']) || !isset($data['signature'])) {
            return response()->json(['error' => 'Corrupt License File'], 503);
        }

        // 3. Verify Signature
        $publicKey = file_get_contents($keyPath);
        $payloadJson = json_encode($data['payload']); 
        // Note: Ensure exact JSON reproduction or store raw payload string. 
        // Better: Store raw payload in file.
        
        // Let's assume the file format is: { "payload_raw": "...", "signature": "..." }
        // We will adjust logic to expect this structure.
        
        $valid = openssl_verify($data['payload_raw'], base64_decode($data['signature']), $publicKey, OPENSSL_ALGO_SHA256);

        if ($valid !== 1) {
            return response()->json(['error' => 'Security Error: License Signature Invalid'], 403);
        }

        // 4. Check Expiry
        $payload = json_decode($data['payload_raw'], true);
        $expiry = Carbon::parse($payload['expiry']);
        
        if (Carbon::now()->gt($expiry)) {
            return response()->json(['error' => 'Subscription Expired. Please Pay.'], 402);
        }

        return $next($request);
    }
}
