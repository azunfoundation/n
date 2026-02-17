<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$editions = App\Models\Edition::all();
echo json_encode($editions, JSON_PRETTY_PRINT);
