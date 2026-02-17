
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

echo "Checking schema...\n";

if (Schema::hasTable('users')) {
    if (!Schema::hasColumn('users', 'permissions')) {
        echo "Adding 'permissions' column to 'users' table...\n";
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->json('permissions')->nullable();
            });
            echo "SUCCESS: Column 'permissions' added.\n";
        } catch (\Exception $e) {
            echo "ERROR: " . $e->getMessage() . "\n";
        }
    } else {
        echo "Column 'permissions' already exists.\n";
    }
} else {
    echo "ERROR: Table 'users' does not exist.\n";
}
