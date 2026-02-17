<x-filament::page>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-filament::card>
            <h2 class="text-lg font-bold">Storage Stats</h2>
            <div class="mt-4">
                <div class="text-3xl font-bold text-primary-600">
                    {{ $this->stats['count'] }}
                </div>
                <div class="text-sm text-gray-500">Total Files</div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold text-primary-600">
                    {{ $this->stats['size'] }}
                </div>
                <div class="text-sm text-gray-500">Total Usage</div>
            </div>
        </x-filament::card>

        <x-filament::card>
            <h2 class="text-lg font-bold">Manual Cleanup</h2>
            <p class="text-sm text-gray-500 mb-4">Select a date to delete all files created on or before that date.</p>
            
            <form wire:submit.prevent="deleteFiles">
                {{ $this->form }}
                
                <div class="mt-4 flex justify-end">
                    <x-filament::button type="submit" color="danger">
                        Run Cleanup
                    </x-filament::button>
                </div>
            </form>
        </x-filament::card>
    </div>
</x-filament::page>
