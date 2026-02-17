<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateSuperAdmin extends Command
{
    protected $signature = 'make:super-admin';
    protected $description = 'Creates the specific Super Admin user';

    public function handle()
    {
        $email = 'creativals.com@gmail.com';
        $password = '95731428479701633754';

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Super Admin',
                'password' => Hash::make($password),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]
        );

        $this->info("Super Admin user created/updated: {$email}");
    }
}
