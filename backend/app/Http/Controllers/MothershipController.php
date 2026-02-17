<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class MothershipController extends Controller
{
    public function activate(Request $request)
    {
        // 1. Validate Input
        $request->validate([
            'license_key' => 'required',
            'domain' => 'required'
        ]);

        // 2. Mock Logic: Verify Key (In real app, check DB)
        // For demo, we accept 'EPAPER-DEMO-KEY'
        if ($request->license_key !== 'EPAPER-DEMO-KEY') {
            return response()->json(['error' => 'Invalid License Key'], 403);
        }

        // 3. Create Payload
        $payload = [
            'domain' => $request->domain,
            'expiry' => Carbon::now()->addYear()->toIso8601String(),
            'features' => ['ads', 'whitelabel', 'clipper'],
            'generated_at' => Carbon::now()->toIso8601String(),
        ];
        $payloadJson = json_encode($payload);

        // 4. Sign Payload with Private Key
        $privateKey = file_get_contents(storage_path('app/mothership.private.key'));
        openssl_sign($payloadJson, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        return response()->json([
            'status' => 'active',
            'license_data' => $payload,
            'signature' => base64_encode($signature)
        ]);
    }

    public function heartbeat(Request $request)
    {
        // Similar logic, but just returns new expiry
        return $this->activate($request);
    }
}
