<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pages = App\Models\Page::all();
echo "Found " . $pages->count() . " pages.\n";

foreach ($pages as $page) {
    if (!$page->image_path) continue;

    $path = storage_path('app/public/' . $page->image_path);
    if (file_exists($path)) {
        list($width, $height) = getimagesize($path);
        
        // Only update if different
        if ($page->width != $width || $page->height != $height) {
            echo "Updating Page {$page->id}: {$page->width}x{$page->height} -> {$width}x{$height}\n";
            $page->width = $width;
            $page->height = $height;
            $page->save();
        } else {
             echo "Page {$page->id} already correct ({$width}x{$height}).\n";
        }
    } else {
        echo "File not found for Page {$page->id}: $path\n";
    }
}
echo "Done.\n";
