<x-filament::page>
    <form wire:submit.prevent="generate">
        {{ $this->form }}
        
        <div class="mt-4 flex justify-end">
            <x-filament::button type="submit">
                Generate Message
            </x-filament::button>
        </div>
    </form>

    @if($generatedMessage)
        <div class="mt-8 p-4 bg-gray-100 rounded-lg border border-gray-300 dark:bg-gray-800 dark:border-gray-700">
            <h3 class="text-lg font-bold mb-2">🚀 Ready to Share</h3>
            
            <div class="relative">
                <textarea 
                    readonly 
                    rows="10" 
                    class="w-full p-4 rounded border border-gray-300 font-mono text-sm bg-white dark:bg-gray-900"
                    id="whatsapp-msg"
                >{{ $generatedMessage }}</textarea>

                <div class="mt-2 flex justify-end" x-data="{ copied: false }">
                    <button 
                        @click="
                            navigator.clipboard.writeText(document.getElementById('whatsapp-msg').value);
                            copied = true;
                            setTimeout(() => copied = false, 2000);
                        "
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 flex items-center gap-2"
                    >
                        <span x-show="!copied">📋 Copy Text</span>
                        <span x-show="copied">✅ Copied!</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</x-filament::page>
