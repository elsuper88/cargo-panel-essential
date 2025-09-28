<?php

namespace App\Filament\Infolists\Components;

use Filament\Infolists\Components\Entry;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Blade;

class PropertiesListEntry extends Entry
{
    protected string $view = 'filament.infolists.components.properties-list-entry';

    public static function make(?string $name = null): static
    {
        return parent::make($name);
    }

    public function getViewData(): array
    {
        $data = parent::getViewData();
        
        $properties = $this->getState()['properties'] ?? '';
        $selectedProperties = $this->getState()['selected_properties'] ?? '';
        
        $data['processedProperties'] = $this->processProperties($properties, $selectedProperties);
        
        return $data;
    }

    protected function processProperties($properties, $selectedProperties): array
    {
        if (empty($properties)) {
            return [];
        }

        // Convertir properties a array si es string
        $propertiesArray = is_string($properties) ?
            array_filter(array_map('trim', explode(',', $properties))) :
            (array) $properties;

        // Convertir selectedProperties a array si es string
        $selectedArray = [];
        if ($selectedProperties) {
            $selectedArray = is_string($selectedProperties) ?
                array_filter(array_map('trim', explode(',', $selectedProperties))) :
                (array) $selectedProperties;
        }

        return collect($propertiesArray)->map(function ($property) use ($selectedArray) {
            $isSelected = in_array($property, $selectedArray);
            $icon = $isSelected ? 'gmdi-check-box-r' : 'gmdi-check-box-outline-blank';
            $color = $isSelected ? 'primary' : 'gray';
            
            return [
                'property' => $property,
                'is_selected' => $isSelected,
                'icon' => $icon,
                'color' => $color
            ];
        })->toArray();
    }
}
