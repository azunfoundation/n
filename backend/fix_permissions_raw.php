
try {
    echo "Checking for 'permissions' column...\n";
    $hasColumn = \Illuminate\Support\Facades\Schema::hasColumn('users', 'permissions');
    
    if (!$hasColumn) {
        echo "Column missing. Adding 'permissions' column via raw SQL...\n";
        // Use JSON type for permissions
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE users ADD COLUMN permissions TEXT NULL');
        echo "SUCCESS: Column added.\n";
    } else {
        echo "Column already exists.\n";
    }
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
