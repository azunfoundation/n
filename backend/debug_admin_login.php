<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'admin@epaper.com';
$password = 'password'; // Simple password for testing

try {
    echo "Checking for user: $email\n";
    $user = User::where('email', $email)->first();

    if (!$user) {
        echo "User not found. Creating...\n";
        $user = new User();
        $user->email = $email;
        $user->name = 'Test Admin';
        $user->role = 'admin'; // Regular Admin role
    } else {
        echo "User found. ID: " . $user->id . "\n";
        $user->role = 'admin'; // Ensure role is correct
    }

    $user->password = Hash::make($password);
    $user->email_verified_at = now();
    $user->save();

    echo "Password reset to: '$password'\n";
    echo "User Role: " . $user->role . "\n";
    
    // Verify login attempt programmatically
    if (auth()->attempt(['email' => $email, 'password' => $password])) {
        echo "SUCCESS: Auth attempt successful.\n";
    } else {
        echo "FAILURE: Auth attempt failed.\n";
    }

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
