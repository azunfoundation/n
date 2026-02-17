<x-filament::page>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <x-filament::card>
            <div class="flex flex-col items-center justify-center space-y-4">
                <div class="p-4 bg-primary-100 rounded-full text-primary-600">
                    <x-heroicon-o-trash class="w-8 h-8"/>
                </div>
                <h2 class="text-lg font-bold">Clear All Caches</h2>
                <p class="text-sm text-gray-500 text-center">
                    Clears application, config, route, and view caches. Recommended for most issues.
                </p>
                <x-filament::button wire:click="clearAllCache" color="danger" size="lg" class="w-full">
                    Clear All
                </x-filament::button>
            </div>
        </x-filament::card>

        <x-filament::card>
            <div class="flex flex-col items-center justify-center space-y-4">
                <div class="p-4 bg-gray-100 rounded-full text-gray-600">
                    <x-heroicon-o-cog class="w-8 h-8"/>
                </div>
                <h2 class="text-lg font-bold">Config Cache</h2>
                <p class="text-sm text-gray-500 text-center">
                    Useful if you entered new .env variables or changed config files.
                </p>
                <x-filament::button wire:click="clearConfigCache" color="secondary" class="w-full">
                    Clear Config
                </x-filament::button>
            </div>
        </x-filament::card>

        <x-filament::card>
            <div class="flex flex-col items-center justify-center space-y-4">
                <div class="p-4 bg-gray-100 rounded-full text-gray-600">
                    <x-heroicon-o-map class="w-8 h-8"/>
                </div>
                <h2 class="text-lg font-bold">Route Cache</h2>
                <p class="text-sm text-gray-500 text-center">
                    Use this if you added new routes but getting 404 errors.
                </p>
                <x-filament::button wire:click="clearRouteCache" color="secondary" class="w-full">
                    Clear Routes
                </x-filament::button>
            </div>
        </x-filament::card>

        <x-filament::card>
            <div class="flex flex-col items-center justify-center space-y-4">
                <div class="p-4 bg-gray-100 rounded-full text-gray-600">
                    <x-heroicon-o-eye class="w-8 h-8"/>
                </div>
                <h2 class="text-lg font-bold">View Cache</h2>
                <p class="text-sm text-gray-500 text-center">
                    Clears compiled blade templates. Use if UI changes aren't showing.
                </p>
                <x-filament::button wire:click="clearViewCache" color="secondary" class="w-full">
                    Clear Views
                </x-filament::button>
            </div>
        </x-filament::card>

    </div>
</x-filament::page>
