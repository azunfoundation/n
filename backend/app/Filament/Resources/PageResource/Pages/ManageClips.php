<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Models\ArticleClip;
use App\Models\Page as PageModel;
use Filament\Resources\Pages\Page;
use Filament\Notifications\Notification;

class ManageClips extends Page
{
    protected static string $resource = PageResource::class;

    protected static string $view = 'filament.resources.page-resource.pages.manage-clips';

    public PageModel $record;
    public $clips = [];

    public function mount($record)
    {
        if ($record instanceof PageModel) {
            $this->record = $record->load('articleClips');
        } else {
            $this->record = PageModel::with('articleClips')->findOrFail($record);
        }
        $this->clips = $this->record->articleClips->toArray();
    }

    public function saveClips($newClips)
    {
        // Simple syncing logic
        $sentIds = collect($newClips)->pluck('id')->filter();
        
        // Delete removed
        $this->record->articleClips()->whereNotIn('id', $sentIds)->delete();

        foreach ($newClips as $clipData) {
            if (isset($clipData['id'])) {
                ArticleClip::where('id', $clipData['id'])->update([
                    'x' => $clipData['x'],
                    'y' => $clipData['y'],
                    'width' => $clipData['width'],
                    'height' => $clipData['height'],
                    // 'title' => $clipData['title'] ?? null, 
                ]);
            } else {
                $this->record->articleClips()->create([
                    'x' => $clipData['x'],
                    'y' => $clipData['y'],
                    'width' => $clipData['width'],
                    'height' => $clipData['height'],
                ]);
            }
        }

        $this->clips = $this->record->refresh()->articleClips->toArray();
        
        Notification::make() 
            ->title('Clips saved successfully')
            ->success()
            ->send();
    }
}
