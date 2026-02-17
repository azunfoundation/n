<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $lead = \App\Models\Lead::create($validated);

        return response()->json(['message' => 'Subscription request received!', 'lead' => $lead], 201);
    }
}
