<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "--- RESETTING REPORTER PASSWORD ---\n";

$email = 'reporter@epaper.com';
$user = User::where('email', $email)->first();

if ($user) {
    $user->password = Hash::make('password');
    $user->role = 'reporter'; // Ensure role is correct
    $user->save();
    echo "SUCCESS: Password for '$email' reset to 'password'. Role is '{$user->role}'.\n";
} else {
    echo "Creating user $email...\n";
    User::create([
        'name' => 'Reporter',
        'email' => $email,
        'password' => Hash::make('password'),
        'role' => 'reporter',
    ]);
    echo "SUCCESS: Created user '$email' with password 'password'.\n";
}
