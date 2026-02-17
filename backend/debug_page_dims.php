<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$page = App\Models\Page::first();
if ($page) {
    echo "ID: " . $page->id . "\n";
    echo "Width: " . ($page->width ?? 'NULL') . "\n";
    echo "Height: " . ($page->height ?? 'NULL') . "\n";
    echo "Image: " . $page->image_path . "\n";
} else {
    echo "No pages found.\n";
}
