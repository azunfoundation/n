<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$clips = App\Models\ArticleClip::whereNull('slug')->get();
echo "Found " . $clips->count() . " clips without slug.\n";

foreach ($clips as $clip) {
    if (!$clip->title) {
        $clip->title = 'News Clip ' . $clip->id;
    }
    
    // Trigger save to hit the observer/boot logic we added earlier
    // Or manually generate if observer logic is tricky in script
    $baseSlug = \Illuminate\Support\Str::slug($clip->title);
    $slug = $baseSlug;
    $count = 1;
    while (App\Models\ArticleClip::where('slug', $slug)->where('id', '!=', $clip->id)->exists()) {
        $slug = $baseSlug . '-' . $count++;
    }
    $clip->slug = $slug;
    $clip->save();
    echo "Updated Clip {$clip->id} with slug: {$clip->slug}\n";
}
echo "Done.\n";
