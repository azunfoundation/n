<?php

namespace App\Services;

use App\Models\Page;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Str;

class ClipGenerationService
{
    public function generateClip(Page $page, array $coordinates)
    {
        ini_set('memory_limit', '512M'); // Increase memory for image processing

        // 1. Validate coordinates
        $x = $coordinates['x'];
        $y = $coordinates['y'];
        $width = $coordinates['width'];
        $height = $coordinates['height'];

        // 2. Load Source Image
        // Assuming image_path is stored in storage/app/public
        // intervention/image handling
        $sourcePath = storage_path('app/public/' . $page->image_path);

        if (!file_exists($sourcePath)) {
             // Fallback if stored in public directly
             $sourcePath = public_path($page->image_path);
        }

        if (!file_exists($sourcePath)) {
            throw new \Exception("Source image not found: " . $sourcePath);
        }

        $img = Image::make($sourcePath);

        // 3. Crop
        $img->crop($width, $height, $x, $y);

        // 4. Create Footer
        $footerHeight = 60; // Adjust as needed
        $finalWidth = $width;
        $finalHeight = $height + $footerHeight;

        $canvas = Image::canvas($finalWidth, $finalHeight, '#ffffff');
        $canvas->insert($img, 'top-left', 0, 0);

        // Branding Text
        $date = $page->edition->publish_date->format('d-m-Y'); // Assuming casted to date
        
        $setting = \App\Models\SiteSetting::first();
        $brandName = $setting?->site_name ?? "Creativals";
        $website = $setting?->brand_website ?? "www.creativals.com";

        // Add Footer Background (Optional, plain white is fine)
        
        // Add Text
        // Note: You might need to load a font file. 
        // For now using default font or assume a font exists. 
        // To verify font existence, we'd need to check resources.
        
        $canvas->text($brandName, 10, $height + 35, function($font) {
            $font->size(24);
            $font->color('#000000');
            $font->align('left');
            $font->valign('bottom');
        });

        $canvas->text($date, $finalWidth / 2, $height + 35, function($font) {
            $font->size(16);
            $font->color('#555555');
            $font->align('center');
            $font->valign('bottom');
        });

        $canvas->text($website, $finalWidth - 10, $height + 35, function($font) {
            $font->size(16);
            $font->color('#0000ff');
            $font->align('right');
            $font->valign('bottom');
        });

        // 5. Save
        $filename = 'clips/' . Str::uuid() . '.jpg';
        $storagePath = storage_path('app/public/' . $filename);
        
        // Ensure directory exists
        if (!file_exists(dirname($storagePath))) {
            mkdir(dirname($storagePath), 0755, true);
        }

        $canvas->save($storagePath, 90);

        return $filename;
    }
}
