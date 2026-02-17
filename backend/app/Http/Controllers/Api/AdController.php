<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\AdZone;
use Illuminate\Http\Request;

class AdController extends Controller
{
    public function index($zone)
    {
        $adZone = AdZone::where('placement', $zone)->where('is_active', true)->first();

        if (!$adZone) {
            $adZone = AdZone::where('name', $zone)->where('is_active', true)->first();
        }

        if (!$adZone) {
            return response()->json([], 404);
        }

        $ads = $adZone->ads()->active()->inRandomOrder()->take(5)->get();

        // Transform image paths to full URLs
        $ads->transform(function ($ad) {
            $ad->image_url = asset('storage/' . $ad->image_path);
            return $ad;
        });

        return response()->json($ads);
    }

    public function click(Request $request, $id)
    {
        $ad = Ad::findOrFail($id);
        $ad->increment('clicks');
        
        return response()->json(['success' => true]);
    }
}
