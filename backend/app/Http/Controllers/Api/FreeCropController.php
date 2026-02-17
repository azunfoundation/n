<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\ClipGenerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FreeCropController extends Controller
{
    protected $clipService;

    public function __construct(ClipGenerationService $clipService)
    {
        $this->clipService = $clipService;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page_id' => 'required|exists:pages,id',
            'x' => 'required|integer',
            'y' => 'required|integer',
            'width' => 'required|integer|min:10',
            'height' => 'required|integer|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $page = Page::with('edition')->findOrFail($request->page_id);
            $filename = $this->generateTempClip($page, $request->only(['x', 'y', 'width', 'height']));

            // Return Short URL
            return response()->json([
                'success' => true,
                'public_url' => url('/s/' . $filename),
                'file_path' => 'temp-crops/' . $filename
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function serveShortUrl($filename)
    {
        // Sanitize filename to prevent directory traversal
        if (!preg_match('/^[a-zA-Z0-9]+$/', $filename)) {
            abort(404);
        }

        $path = storage_path('app/public/temp-crops/' . $filename . '.jpg');

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    }

    private function generateTempClip($page, $coordinates)
    {
        $sourcePath = storage_path('app/public/' . $page->image_path);
        
        $manager = new \Intervention\Image\ImageManager(['driver' => 'gd']);
        $img = $manager->make($sourcePath);

        $img->crop(
            $coordinates['width'], 
            $coordinates['height'], 
            $coordinates['x'], 
            $coordinates['y']
        );

        $setting = \App\Models\SiteSetting::first();
        $brandName = $setting?->site_name ?? "Creativals";
        $website = $setting?->brand_website ?? "www.creativals.com";
        
        $footerHeight = 40;
        $finalWidth = $coordinates['width'];
        $finalHeight = $coordinates['height'] + $footerHeight;
        
        $canvas = $manager->canvas($finalWidth, $finalHeight, '#ffffff');
        $canvas->insert($img, 'top-left', 0, 0);
        
        $canvas->text($brandName, 10, $finalHeight - 12, function($font) {
            $font->size(14);
            $font->color('#000000');
            $font->align('left');
            $font->valign('bottom');
        });

        $canvas->text($website, $finalWidth - 10, $finalHeight - 12, function($font) {
            $font->size(14);
            $font->color('#000000');
            $font->align('right');
            $font->valign('bottom');
        });

        // Short Filename
        $shortName = Str::random(8);
        $filename = $shortName . '.jpg';
        $fullPath = storage_path('app/public/temp-crops/' . $filename);
        
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        $canvas->save($fullPath, 90);

        return $shortName; // Return just the ID part
    }
}
