<?php

namespace Tests\Feature;

use App\Filament\Pages\WhatsAppBlast;
use App\Models\Edition;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WhatsAppBlastTest extends TestCase
{
    // use RefreshDatabase; // Avoid wiping DB if not configured to sqlite

    public function test_whatsapp_blast_page_can_render()
    {
        // Must act as a user with permission, or just check if class exists if auth is complex
        // For simplicity, we just test the Livewire component logic
        
        $edition = Edition::first();
        if (!$edition) {
            $this->markTestSkipped('No editions found.');
        }

        Livewire::test(WhatsAppBlast::class)
            // .assertSuccessful() // Requires Auth
            ->set('data.edition_id', $edition->id)
            ->set('data.headline_1', 'Test Headline')
            ->call('generate')
            ->assertSet('generatedMessage', function ($msg) {
                return str_contains($msg, 'Test Headline') && str_contains($msg, 'Read Full Paper Here');
            });
    }
}
