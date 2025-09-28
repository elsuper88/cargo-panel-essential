<div class="grid grid-cols-2 gap-3">
    @foreach($processedProperties as $property)
        <div class="flex items-center gap-2">
            <x-filament::icon
                :icon="$property['icon']"
                :class="$property['is_selected'] ? 'h-5 w-5 text-primary-600 dark:text-primary-400' : 'h-5 w-5 text-gray-400 dark:text-gray-500'"
            />
            <span class="font-medium text-base">{{ $property['property'] }}</span>
        </div>
    @endforeach
</div>
