@php
    $properties = $state['properties'] ?? '';
    $selectedProperties = $state['selectedProperties'] ?? '';

    if (!$properties) {
        $formattedProperties = [];
    } else {
        $propsArr = is_string($properties) ? array_map('trim', explode(',', $properties)) : (array)$properties;
        $selectedArr = $selectedProperties ? (is_string($selectedProperties) ? array_map('trim', explode(',', $selectedProperties)) : (array)$selectedProperties) : [];

        $formattedProperties = collect($propsArr)->map(fn($prop, $i) => [
            'property' => $prop,
            'is_selected' => in_array($prop, $selectedArr),
            'index' => $i
        ]);
    }
@endphp

<div>
    <div class="grid grid-cols-2 gap-2">
        @foreach($formattedProperties as $property)
            <div class="flex items-center space-x-2">
                @if($property['is_selected'])
                    <x-heroicon-o-check-circle class="w-5 h-5 text-primary-600" />
                @else
                    <x-heroicon-o-minus class="w-5 h-5 text-gray-400" />
                @endif
                <span class="font-semibold">{{ $property['property'] }}</span>
            </div>
        @endforeach
    </div>
</div>
