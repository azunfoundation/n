<?php

namespace App\Observers;

use App\Models\Edition;
use App\Models\Page;
use Spatie\PdfToImage\Pdf;
use Illuminate\Support\Facades\Storage;

class EditionObserver
{
    public function created(Edition $edition)
    {
        $this->processPdf($edition);
    }

    public function updated(Edition $edition)
    {
        // Only re-process if the PDF path actually changed
        if ($edition->isDirty('pdf_path')) {
            // Optional: Delete old pages?
            $this->processPdf($edition);
        }
    }

    protected function processPdf(Edition $edition)
    {
        if (!$edition->pdf_path) return;

        // Update status
        $edition->updateQuietly(['status' => 'processing']);

        try {
            $absolutePath = storage_path('app/public/' . $edition->pdf_path);
            
            if (!file_exists($absolutePath)) {
                 $absolutePath = storage_path('app/' . $edition->pdf_path);
            }

            if (!file_exists($absolutePath)) return;

            // Output Directory
            $date = $edition->publish_date->format('Y-m-d');
            $outputDir = "editions/{$date}/{$edition->id}"; // Unique per edition
            $absoluteOutputDir = storage_path("app/public/{$outputDir}");
            
            // Ensure directory exists
            if (!file_exists($absoluteOutputDir)) {
                mkdir($absoluteOutputDir, 0777, true);
            }

            // GHOSTSCRIPT COMMAND
            // Convert PDF to JPGs (One image per page)
            // -dNOPAUSE -dBATCH -sDEVICE=jpeg -r150 -sOutputFile="page_%d.jpg" "source.pdf"
            
            $gsPath = '"C:\Program Files\gs\gs10.04.0\bin\gswin64c.exe"';
            $outputPattern = $absoluteOutputDir . '\page_%d.jpg';
            
            $command = "$gsPath -dNOPAUSE -dBATCH -sDEVICE=jpeg -r150 -dTextAlphaBits=4 -dGraphicsAlphaBits=4 -sOutputFile=\"$outputPattern\" \"$absolutePath\"";
            
            // Execute
            shell_exec($command);

            // Scan directory for generated files to create DB records
            $files = scandir($absoluteOutputDir);
            $pageCount = 0;
            
            foreach ($files as $file) {
                if (preg_match('/page_(\d+)\.jpg/', $file, $matches)) {
                    $pageCount++;
                    $pageNumber = (int)$matches[1];
                    
                    Page::firstOrCreate(
                        [
                            'edition_id' => $edition->id, 
                            'page_number' => $pageNumber
                        ],
                        [
                            'image_path' => "{$outputDir}/{$file}",
                            'width' => 1000, 
                            'height' => 1400
                        ]
                    );
                }
            }

            $edition->updateQuietly(['status' => 'published']);

        } catch (\Exception $e) {
             \Log::error("PDF Processing Failed: " . $e->getMessage());
        }
    }
}
