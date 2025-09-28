<div class="grid grid-cols-2 gap-2">
    @foreach($processedProperties as $property)
        <div class="flex items-center gap-2">
            @if($property['is_selected'])
                <x-filament::icon 
                    icon="gmdi-check-box-r" 
                    class="h-4 w-4 text-primary-500 dark:text-primary-400"
                />
            @else
                <x-filament::icon 
                    icon="gmdi-check-box-outline-blank" 
                    class="h-4 w-4 text-gray-500 dark:text-gray-400"
                />
            @endif
            <span class="font-semibold text-sm">{{ $property['property'] }}</span>
        </div>
    @endforeach
</div>
