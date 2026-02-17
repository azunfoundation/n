<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanupFreeCrops extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cleanup:free-crops';
    protected $description = 'Clean up temporary free crop images older than 24 hours';

    public function handle()
    {
        $directory = storage_path('app/public/temp-crops');
        
        if (!is_dir($directory)) {
            $this->info("Directory not found: $directory");
            return 0;
        }

        $files = glob($directory . '/*');
        $now = time();
        $count = 0;

        foreach ($files as $file) {
            if (is_file($file)) {
                if ($now - filemtime($file) >= 24 * 60 * 60) {
                    unlink($file);
                    $count++;
                }
            }
        }

        $this->info("Deleted $count old temporary crop files.");
        return 0;
    }
}
