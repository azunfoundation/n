<?php

namespace App\Http\Controllers;

use App\Models\Edition;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\PdfToImage\Pdf;

class EditionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|file|mimes:pdf', // 'image' field because frontend might call it that or 'pdf'
            'date' => 'required|date',
            'name' => 'required|string',
        ]);

        $pdfFile = $request->file('image');
        $date = $request->date;
        
        // 1. Store PDF
        $path = $pdfFile->storeAs("public/editions/{$date}", 'full_edition.pdf');
        
        $edition = Edition::create([
            'name' => $request->name,
            'publish_date' => $date,
            'pdf_path' => $path,
            'status' => 'processing'
        ]);

        // 2. Process Pages (In real app, dispatch Job)
        // For Local verify: do it inline (might be slow)
        try {
            $pathToPdf = storage_path("app/{$path}");
            $pdf = new Pdf($pathToPdf);
            $totalPages = $pdf->getNumberOfPages();

            for ($i = 1; $i <= $totalPages; $i++) {
                $imageName = "page_{$i}.jpg";
                $savePath = storage_path("app/public/editions/{$date}/{$imageName}");
                
                $pdf->setPage($i)
                    ->saveImage($savePath);

                Page::create([
                    'edition_id' => $edition->id,
                    'page_number' => $i,
                    'image_path' => "editions/{$date}/{$imageName}",
                    'width' => 1000, // Placeholder, can get real dims
                    'height' => 1400
                ]);
            }

            $edition->update(['status' => 'published']);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return response()->json(['message' => 'Edition Processed', 'edition' => $edition->load('pages')]);
    }

    public function latest(Request $request)
    {
        // Default to 'Main' region if not specified
        $regionName = $request->query('region', 'Main');
        
        // Find Region by Name (or Slug)
        $region = \App\Models\Region::where('name', $regionName)->orWhere('slug', $regionName)->first();
        $regionId = $region ? $region->id : null;

        $edition = Edition::where('status', 'published')
            ->when($regionId, function($q) use ($regionId) {
                return $q->where('region_id', $regionId);
            })
            ->orderBy('publish_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->with(['pages.articleClips'])
            ->first();

        // Fallback: If no edition for this region, try finding Main edition
        if (!$edition && $regionName !== 'Main') {
             $mainRegion = \App\Models\Region::where('name', 'Main')->first();
             if ($mainRegion) {
                 $edition = Edition::where('status', 'published')
                    ->where('region_id', $mainRegion->id)
                    ->orderBy('publish_date', 'desc')
                    ->with(['pages.articleClips'])
                    ->first();
             }
        }

        if (!$edition) {
            return response()->json(['error' => 'No published editions found.'], 404);
        }

        return response()->json($edition);
    }

    public function getAvailableDates()
    {
        $dates = Edition::where('status', 'published')
            ->orderBy('publish_date', 'desc')
            ->pluck('publish_date')
            ->map(function ($date) {
                return $date->format('Y-m-d');
            })
            ->unique()
            ->values();

        return response()->json($dates);
    }

    public function getHomeGrid()
    {
        // 1. Get Top Level Regions
        $regions = \App\Models\Region::whereNull('parent_id')->with(['children'])->get();

        $grid = $regions->map(function ($parent) {
            
            // Get children IDs (including self if needed, but usually we just show children)
            $childIds = $parent->children->pluck('id');
            if ($childIds->isEmpty()) {
                // If no children, maybe show editions for this region itself?
                $childIds = collect([$parent->id]);
            }

            // Ideally we want: For each CHILD region, get its LATEST edition.
            $editions = collect();
            
            if ($parent->children->isNotEmpty()) {
                foreach ($parent->children as $child) {
                     $latest = \App\Models\Edition::where('region_id', $child->id)
                        ->where('status', 'published')
                        ->latest('publish_date')
                        ->first();
                     
                     if ($latest) {
                         // Get Thumbnail (Page 1)
                         $firstPage = $latest->pages()->where('page_number', 1)->first();
                         $editions->push([
                             'region_name' => $child->name,
                             'region_slug' => $child->slug,
                             'edition_id' => $latest->id,
                             'publish_date' => $latest->publish_date,
                             'thumbnail' => $firstPage ? $firstPage->image_path : null, // Controller usually returns raw path, frontend handles full URL
                         ]);
                     }
                }
            } else {
                 // For the parent itself if no children
                 $latest = \App\Models\Edition::where('region_id', $parent->id)
                    ->where('status', 'published')
                    ->latest('publish_date')
                    ->first();
                 if ($latest) {
                     $firstPage = $latest->pages()->where('page_number', 1)->first();
                     $editions->push([
                         'region_name' => $parent->name,
                         'region_slug' => $parent->slug,
                         'edition_id' => $latest->id,
                         'publish_date' => $latest->publish_date,
                         'thumbnail' => $firstPage ? $firstPage->image_path : null,
                     ]);
                 }
            }

            return [
                'region' => $parent->name,
                'editions' => $editions
            ];
        });

        return response()->json($grid);
    }
    
    public function getAvailableRegions()
    {
        // Return full hierarchy: Parent -> Children
        $regions = \App\Models\Region::whereNull('parent_id')
            ->with('children')
            ->get()
            ->map(function ($parent) {
                return [
                    'id' => $parent->id,
                    'name' => $parent->name,
                    'slug' => $parent->slug,
                    'children' => $parent->children->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'slug' => $child->slug,
                        ];
                    })
                ];
            });

        return response()->json($regions);
    }

    public function search(\Illuminate\Http\Request $request)
    {
        $query = $request->input('q');
        if (!$query) return response()->json(['editions' => [], 'regions' => []]);

        $editions = \App\Models\Edition::where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('publish_date', 'like', "%{$query}%")
                  ->orWhereHas('region', function($q) use ($query) {
                      $q->where('name', 'like', "%{$query}%");
                  });
            })
            ->with(['region', 'pages' => function($q) {
                $q->where('page_number', 1);
            }])
            ->orderBy('publish_date', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($edition) {
                 return [
                    'id' => $edition->id,
                    'name' => $edition->name,
                    'region_slug' => $edition->relationLoaded('region') ? optional($edition->getRelation('region'))->slug : null,
                    'publish_date' => $edition->publish_date->format('Y-m-d'),
                    'thumbnail' => $edition->pages->first() ? $edition->pages->first()->image_path : null
                 ];
            });

        $regions = \App\Models\Region::where('name', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json([
            'editions' => $editions,
            'regions' => $regions
        ]);
    }
    
    public function show($date, Request $request)
    {
        $regionName = $request->query('region', 'Main');
        $region = \App\Models\Region::where('name', $regionName)->orWhere('slug', $regionName)->first();
        $regionId = $region ? $region->id : null;

        $edition = Edition::with(['pages.articleClips'])
            ->whereDate('publish_date', $date)
            ->where('status', 'published')
            ->when($regionId, function($q) use ($regionId) {
                return $q->where('region_id', $regionId);
            })
            ->first();

        // Fallback to Main if region not found for that date
        if (!$edition) {
             $mainRegion = \App\Models\Region::where('name', 'Main')->first();
             if ($mainRegion) {
                 $edition = Edition::with(['pages.articleClips'])
                    ->whereDate('publish_date', $date)
                    ->where('status', 'published')
                    ->where('region_id', $mainRegion->id)
                    ->firstOrFail();
             } else {
                 abort(404, 'Edition not found');
             }
        }

        return response()->json($edition);
    }
}
