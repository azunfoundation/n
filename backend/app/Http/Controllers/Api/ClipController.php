<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Clip;
use App\Models\ArticleClip;
use App\Models\Page;
use App\Services\ClipGenerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClipController extends Controller
{
    protected $clipService;

    public function __construct(ClipGenerationService $clipService)
    {
        $this->clipService = $clipService;
    }

    public function crop(Request $request)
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

        $page = Page::with('edition')->findOrFail($request->page_id);
        
        try {
            $imagePath = $this->clipService->generateClip($page, $request->only(['x', 'y', 'width', 'height']));

            // Create Clip record to track it (using generated Clip model)
            $clip = Clip::create([
                'page_id' => $page->id,
                'coordinates' => $request->only(['x', 'y', 'width', 'height']),
                'image_path' => $imagePath,
                'public_url' => asset('storage/' . $imagePath),
            ]);

            return response()->json([
                'success' => true,
                'public_url' => $clip->public_url,
                'clip_id' => $clip->id
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        // 1. Try finding ArticleClip by Slug (Priority for SEO pages)
        $articleClip = ArticleClip::with(['page.edition'])->where('slug', $id)->first();

        // Fetch Site Settings
        $settings = \App\Models\SiteSetting::first();
        $siteName = $settings?->site_name ?? "EPAPER LIVE";
        $website = $settings?->brand_website ?? url('/');

        if ($articleClip) {
            $articleClip->increment('views');

            // --- Auto-Generate Image if Missing ---
            $finalArticleUrl = $articleClip->article_url;
            
            // If no URL stored, or file doesn't exist, generate it now.
            if (!$finalArticleUrl || !file_exists(storage_path('app/public/' . str_replace(url('storage/'), '', $finalArticleUrl)))) {
                try {
                    $imagePath = $this->clipService->generateClip($articleClip->page, [
                        'x' => $articleClip->x,
                        'y' => $articleClip->y,
                        'width' => $articleClip->width,
                        'height' => $articleClip->height,
                    ]);
                    
                    $finalArticleUrl = asset('storage/' . $imagePath);
                    
                    // Save to DB so we don't regen next time
                    $articleClip->article_url = $finalArticleUrl;
                    $articleClip->save();

                } catch (\Exception $e) {
                    // Log error but fallback to full page if generation fails
                    \Illuminate\Support\Facades\Log::error("Failed to auto-gen clip: " . $e->getMessage());
                }
            }
            // --------------------------------------

            return response()->json([
                'id' => $articleClip->id,
                'title' => $articleClip->title,
                'slug' => $articleClip->slug,
                'description' => $articleClip->description,
                'content' => $articleClip->content,
                'views' => $articleClip->views,
                'image_url' => $finalArticleUrl, // Use the guaranteed URL
                'page_image_url' => asset('storage/' . $articleClip->page->image_path),
                'coordinates' => [
                    'x' => $articleClip->x,
                    'y' => $articleClip->y,
                    'width' => $articleClip->width,
                    'height' => $articleClip->height,
                ],
                'edition_date' => $articleClip->page->edition->publish_date,
                'edition_name' => $articleClip->page->edition->name,
                'page_number' => $articleClip->page->page_number,
                'type' => 'article',
                'site_name' => $siteName,       // Added
                'brand_website' => $website     // Added
            ]);
        }

        // 2. Try finding User Clip by ID (numeric)
        if (is_numeric($id)) {
            $userClip = Clip::with(['page.edition'])->find($id);
            if ($userClip) {
                 return response()->json([
                    'id' => $userClip->id,
                    'title' => "Custom Clip",
                    'slug' => null,
                    'description' => null,
                    'image_url' => $userClip->public_url,
                    'page_image_url' => asset('storage/' . $userClip->page->image_path),
                    'edition_date' => $userClip->page->edition->publish_date,
                    'edition_name' => $userClip->page->edition->name,
                    'page_number' => $userClip->page->page_number,
                    'type' => 'custom',
                    'site_name' => $siteName,       // Added
                    'brand_website' => $website     // Added
                ]);
            }
        }

        return response()->json(['error' => 'Clip not found'], 404);
    }
}
