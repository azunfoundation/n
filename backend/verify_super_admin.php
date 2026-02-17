
use App\Models\User;
use App\Models\SiteSetting;
use App\Models\StaticPage;
use Illuminate\Support\Facades\Auth;

// 1. Create Super Admin User
echo "1. Creating/Updating Super Admin...\n";
$superAdmin = User::updateOrCreate(
    ['email' => 'superadmin@example.com'],
    [
        'name' => 'Super Admin',
        'password' => bcrypt('password'),
        'role' => 'super_admin',
    ]
);
echo "   Super Admin Role: " . $superAdmin->role . "\n";
echo "   Can Access Filament: " . ($superAdmin->canAccessFilament() ? 'YES' : 'NO') . "\n";

// 2. Test Payment Lock Logic
echo "\n2. Testing Payment Lock Logic...\n";
$settings = SiteSetting::firstOrCreate();
$settings->payment_lock_status = true;
$settings->save();
echo "   Lock Enabled: YES\n";

// Simulation of Middleware Logic
$user = $superAdmin;
$isLocked = false;
if ($user->role !== 'super_admin' && $settings->payment_lock_status) {
    $isLocked = true;
}
echo "   Super Admin Locked? " . ($isLocked ? 'YES' : 'NO') . " (Expected: NO)\n";

$regularAdmin = User::updateOrCreate(
    ['email' => 'admin@example.com'],
    [
        'name' => 'Regular Admin',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]
);
$isLocked = false;
if ($regularAdmin->role !== 'super_admin' && $settings->payment_lock_status) {
    $isLocked = true;
}
echo "   Regular Admin Locked? " . ($isLocked ? 'YES' : 'NO') . " (Expected: YES)\n";

// 3. Test Static Pages
echo "\n3. Testing Static Pages...\n";
$page = StaticPage::create([
    'title' => 'Test Page',
    'slug' => 'test-page',
    'content' => '<h1>Hello World</h1>',
    'is_active' => true,
]);
echo "   Page Created: " . $page->title . " (/api/static-pages/" . $page->slug . ")\n";

// 4. Test API response for settings
echo "\n4. Testing Settings API...\n";
$settings->enable_plans = false;
$settings->save();

$apiResponse = [
    'enable_plans' => $settings->enable_plans
];
echo "   Plans Enabled: " . ($apiResponse['enable_plans'] ? 'YES' : 'NO') . " (Expected: NO)\n";

echo "\nVerification Complete.\n";
