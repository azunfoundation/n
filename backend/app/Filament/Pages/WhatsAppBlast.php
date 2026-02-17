<?php

namespace App\Filament\Pages;

use App\Models\Edition;
use Filament\Forms;
use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

class WhatsAppBlast extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chat-alt-2';
    protected static ?string $navigationLabel = 'WhatsApp Blast';
    protected static ?string $title = 'WhatsApp Smart Share';

    protected static string $view = 'filament.pages.whats-app-blast';

    public $edition_id;
    public $headline_1;
    public $headline_2;
    public $headline_3;

    public $generatedMessage = '';

    public function mount()
    {
        $this->form->fill([
            'edition_id' => Edition::latest()->first()?->id,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Card::make()
                ->schema([
                    Forms\Components\Select::make('edition_id')
                        ->label('Select Edition')
                        ->options(Edition::latest()->take(10)->pluck('name', 'id')) // Assuming 'name' exists or concat date
                        ->required()
                        ->reactive(),
                    
                    Forms\Components\TextInput::make('headline_1')
                        ->label('🔥 Top Headline')
                        ->placeholder('e.g. Budget 2026 Announced!')
                        ->required(),
                    
                    Forms\Components\TextInput::make('headline_2')
                        ->label('Headline 2')
                        ->placeholder('e.g. New Metro Line Approved'),

                    Forms\Components\TextInput::make('headline_3')
                        ->label('Headline 3')
                        ->placeholder('e.g. Local Sports Update'),
                ])
                ->columns(1),
        ];
    }

    public function generate()
    {
        $data = $this->form->getState();
        $edition = Edition::find($data['edition_id']);
        
        if (!$edition) return;

        $date = $edition->publish_date->format('d M, Y');
        $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
        $link = "{$frontendUrl}/read?date=" . $edition->publish_date->format('Y-m-d');

        $msg = "📅 *Date*: {$date}\n\n";
        $msg .= "📰 *Top Stories*:\n";
        $msg .= "1️⃣ {$data['headline_1']}\n";
        
        if (!empty($data['headline_2'])) {
            $msg .= "2️⃣ {$data['headline_2']}\n";
        }
        
        if (!empty($data['headline_3'])) {
            $msg .= "3️⃣ {$data['headline_3']}\n";
        }

        $msg .= "\n👉 *Read Full Paper Here*: \n{$link}\n\n";
        $msg .= "_Shared via ePaper Live_";

        $this->generatedMessage = $msg;
    }
}
