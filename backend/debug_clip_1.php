<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$slug = 'news-clip-1';
$clip = App\Models\ArticleClip::where('slug', $slug)->with(['page.edition'])->first();

if ($clip) {
    echo "Found Valid ArticleClip:\n";
    echo "ID: " . $clip->id . "\n";
    echo "Slug: " . $clip->slug . "\n";
    echo "Page ID: " . ($clip->page_id ?? 'NULL') . "\n";
    if ($clip->page) {
        echo "Page Image: " . $clip->page->image_path . "\n";
        echo "Edition: " . ($clip->page->edition ? $clip->page->edition->name : 'NULL') . "\n";
    } else {
        echo "Page Relation MISSING!\n";
    }
} else {
    echo "ArticleClip with slug '$slug' NOT FOUND.\n";
    
    // Check if ID 1 exists as a regular Clip
    $regularClip = App\Models\Clip::find(1);
    if ($regularClip) {
         echo "Found Regular Clip with ID 1.\n";
    } else {
        echo "No Regular Clip with ID 1 either.\n";
    }
}
