
use Illuminate\Support\Facades\Schema;

echo "Checking 'users' table schema...\n";

if (Schema::hasTable('users')) {
    echo "Table 'users' exists.\n";
    if (Schema::hasColumn('users', 'permissions')) {
        echo "Column 'permissions' EXISTS.\n";
    } else {
        echo "Column 'permissions' MISSING.\n";
    }
} else {
    echo "Table 'users' MISSING.\n";
}
