<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Plan;

echo "--- Seeding Test Plan ---\n";

$plan = Plan::firstOrCreate(
    ['name' => 'Monthly Premium'],
    [
        'description' => 'Access to all editions for 30 days',
        'price' => 1.00, // INR 1 for testing
        'duration_days' => 30,
        'is_active' => true
    ]
);

echo "Plan Created/Found: {$plan->name} (ID: {$plan->id})\n";
echo "Price: ₹{$plan->price}\n";
echo "Duration: {$plan->duration_days} days\n";
