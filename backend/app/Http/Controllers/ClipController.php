<?php

namespace App\Http\Controllers;

use App\Models\Clip;
use App\Models\Page;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Str;

class ClipController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'page_id' => 'required|exists:pages,id',
            'x' => 'required|numeric',
            'y' => 'required|numeric',
            'width' => 'required|numeric',
            'height' => 'required|numeric',
            'title' => 'nullable|string',
        ]);

        $page = Page::findOrFail($request->page_id);
        
        // 1. Calculate source image path
        // $page->image_path is relative to storage/app/public
        // We need the absolute system path for Intervention Image
        $sourcePath = storage_path('app/public/' . $page->image_path);

        if (!file_exists($sourcePath)) {
            return response()->json(['error' => 'Source page not found'], 404);
        }

        // 2. Crop Image
        $img = Image::make($sourcePath);
        
        // Crop: width, height, x, y
        // Ensure we don't go out of bounds or negative
        $width = max(1, (int)$request->width);
        $height = max(1, (int)$request->height);
        $x = max(0, (int)$request->x);
        $y = max(0, (int)$request->y);

        $img->crop($width, $height, $x, $y);
        
        // 3. Save Clip
        $filename = 'clips/' . Str::random(20) . '.jpg';
        $savePath = storage_path('app/public/' . $filename);
        
        // Ensure directory exists
        if (!file_exists(dirname($savePath))) {
            mkdir(dirname($savePath), 0777, true);
        }

        $img->save($savePath);

        // 4. Record in DB
        $clip = Clip::create([
            'page_id' => $page->id,
            'image_path' => $filename,
            'title' => $request->title ?? 'News Clip',
            'coordinates' => [
                'x' => $request->x,
                'y' => $request->y,
                'w' => $request->width,
                'h' => $request->height
            ],
            'public_url' => url('storage/' . $filename)
        ]);

        return response()->json([
            'message' => 'Clip created successfully',
            'clip' => $clip,
            'share_url' => env('FRONTEND_URL', 'http://localhost:3000') . '/clip/' . $clip->id,
            'id' => $clip->id
        ]);
    }

    public function show($id)
    {
        $clip = Clip::findOrFail($id);
        
        return response()->json([
            'id' => $clip->id,
            'image_url' => url('storage/' . $clip->image_path),
            'title' => $clip->title,
            'description' => "Read this news snippet from our ePaper.",
            'created_at' => $clip->created_at
        ]);
    }

    public function download($id)
    {
        $clip = Clip::findOrFail($id);
        $path = storage_path('app/public/' . $clip->image_path);

        if (!file_exists($path)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        return response()->download($path, 'clip-' . $clip->id . '.jpg');
    }
}
