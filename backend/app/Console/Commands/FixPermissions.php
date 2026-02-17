<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class FixPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fixes the missing permissions column in users table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking users table schema...');

        if (Schema::hasTable('users')) {
            if (!Schema::hasColumn('users', 'permissions')) {
                $this->info("Column 'permissions' is missing. Adding it now...");
                
                try {
                    Schema::table('users', function (Blueprint $table) {
                        $table->json('permissions')->nullable();
                    });
                    $this->info('SUCCESS: Boolean permissions column added.');
                } catch (\Exception $e) {
                    $this->error('Failed to add column using Schema builder. Trying raw SQL...');
                    try {
                        DB::statement('ALTER TABLE users ADD COLUMN permissions TEXT NULL');
                        $this->info('SUCCESS: Column added via Raw SQL.');
                    } catch (\Exception $ex) {
                        $this->error('FATAL: ' . $ex->getMessage());
                    }
                }
            } else {
                $this->info("Column 'permissions' already exists.");
            }
        } else {
            $this->error("Table 'users' does not exist.");
        }
    }
}
