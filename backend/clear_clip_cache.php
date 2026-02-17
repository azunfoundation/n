<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$slug = 'news-clip-2';
$clip = App\Models\ArticleClip::where('slug', $slug)->first();

if ($clip) {
    if ($clip->article_url) {
        // Parse URL to get path
        $urlPath = parse_url($clip->article_url, PHP_URL_PATH); // /storage/clips/xyz.jpg
        $relativePath = str_replace('/storage/', '', $urlPath); // clips/xyz.jpg
        
        $fullPath = storage_path('app/public/' . $relativePath);
        
        echo "Target Path: " . $fullPath . "\n";
        
        if (file_exists($fullPath)) {
            unlink($fullPath);
            echo "Deleted file: $fullPath\n";
        } else {
            echo "File not found at: $fullPath\n";
        }
    } else {
        echo "Clip has no article_url.\n";
    }
} else {
    echo "Clip '$slug' not found.\n";
}
