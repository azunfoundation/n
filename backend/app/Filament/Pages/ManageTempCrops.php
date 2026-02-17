<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class ManageTempCrops extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-trash';
    protected static ?string $navigationLabel = 'Manage Temp Crops';
    protected static ?string $title = 'Temporary Crops Management';
    protected static ?string $slug = 'manage-temp-crops';
    protected static ?int $navigationSort = 100;

    protected static string $view = 'filament.pages.manage-temp-crops';

    public $date_threshold;
    public $stats = [];

    public function mount()
    {
        $this->form->fill();
        $this->updateStats();
    }

    public function updateStats()
    {
        $path = storage_path('app/public/temp-crops');
        if (!File::exists($path)) {
            $this->stats = ['count' => 0, 'size' => '0 MB'];
            return;
        }

        $files = File::files($path);
        $count = count($files);
        $size = 0;
        foreach ($files as $file) {
            $size += $file->getSize();
        }

        $this->stats = [
            'count' => $count,
            'size' => round($size / 1024 / 1024, 2) . ' MB'
        ];
    }

    protected function getFormSchema(): array
    {
        return [
            DatePicker::make('date_threshold')
                ->label('Delete files created on or before')
                ->required()
                ->maxDate(now())
                ->default(now()),
        ];
    }
// ...
    public function deleteFiles()
    {
        $data = $this->form->getState();
        $date = Carbon::parse($data['date_threshold'])->endOfDay();
        
        $path = storage_path('app/public/temp-crops');
        if (!File::exists($path)) {
            Notification::make()->warning()->title('Directory not found')->send();
            return;
        }

        $files = File::files($path);
        $deletedCount = 0;
        $deletedSize = 0;

        foreach ($files as $file) {
            if (Carbon::createFromTimestamp($file->getMTime())->lte($date)) {
                $deletedSize += $file->getSize();
                File::delete($file);
                $deletedCount++;
            }
        }

        Notification::make() 
            ->success()
            ->title('Cleanup Complete')
            ->body("Deleted {$deletedCount} files (" . round($deletedSize / 1024 / 1024, 2) . " MB).")
            ->send();
            
        // Refresh stats
        $this->updateStats();
    }
}
