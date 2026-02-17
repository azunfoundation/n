<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        return \App\Models\Plan::where('is_active', true)->get();
    }

    public function initiate(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $user = $request->user();
        $plan = \App\Models\Plan::find($request->plan_id);

        try {
            $api = new \Razorpay\Api\Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            $orderData = [
                'receipt'         => 'rcpt_' . time(),
                'amount'          => (int)($plan->price * 100), // Amount in paise, cast to int
                'currency'        => 'INR',
                'notes'           => [
                    'plan_id' => $plan->id,
                    'user_id' => $user->id,
                ]
            ];

            $razorpayOrder = $api->order->create($orderData);

            $order = \App\Models\Order::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => $plan->price,
                'status' => 'pending',
            ]);

            return response()->json([
                'order_id' => $razorpayOrder['id'],
                'amount' => $plan->price * 100,
                'key' => env('RAZORPAY_KEY'),
                'name' => 'ePaper Subscription',
                'description' => $plan->name,
                'prefill' => [
                    'name' => $user->name,
                    'email' => $user->email,
                ]
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Razorpay Error: " . $e->getMessage());
            return response()->json(['message' => 'Failed to initiate payment: ' . $e->getMessage()], 500);
        }
    }

    public function verify(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $api = new \Razorpay\Api\Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // Signature valid
            $order = \App\Models\Order::where('razorpay_order_id', $request->razorpay_order_id)->first();
            
            if ($order && $order->status !== 'paid') {
                $order->update([
                    'status' => 'paid',
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature,
                ]);

                // Create Subscription
                $plan = $order->plan;
                \App\Models\Subscription::create([
                    'user_id' => $order->user_id,
                    'plan_id' => $plan->id,
                    'starts_at' => now(),
                    'ends_at' => now()->addDays($plan->duration_days),
                    'status' => 'active',
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                ]);
            }

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }
}
