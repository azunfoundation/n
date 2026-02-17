<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $settings = \App\Models\SiteSetting::first();
        if (!$settings) {
            $settings = \App\Models\SiteSetting::create([
                'site_name' => 'ePaper Live',
                'primary_color' => '#EF4444',
                'secondary_color' => '#1F2937',
            ]);
        }
        return response()->json($settings);
    }
}
