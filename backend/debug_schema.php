<?php

use Illuminate\Support\Facades\Schema;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "--- CHECKING 'USERS' TABLE SCHEMA ---\n";

if (Schema::hasTable('users')) {
    echo "Table 'users' exists.\n";
    $columns = Schema::getColumnListing('users');
    echo "Columns: " . implode(', ', $columns) . "\n";
    
    if (in_array('permissions', $columns)) {
        echo "SUCCESS: 'permissions' column EXISTS.\n";
    } else {
        echo "FAILURE: 'permissions' column is MISSING.\n";
    }
} else {
    echo "CRITICAL: Table 'users' does NOT exist.\n";
}
