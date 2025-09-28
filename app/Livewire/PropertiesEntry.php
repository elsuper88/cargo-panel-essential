<?php

namespace App\Livewire;

use Livewire\Component;

class PropertiesEntry extends Component
{
    public $record;

    public function mount($record = null): void
    {
        $this->record = $record;
    }

    public function render()
    {
        return view('livewire.properties-entry', [
            'processedProperties' => $this->getProcessedProperties()
        ]);
    }

    protected function getProcessedProperties(): array
    {
        if (!$this->record) {
            return [];
        }

        $properties = $this->record->properties ?? '';
        $selectedProperties = $this->record->selected_properties ?? '';

        if (empty($properties)) {
            return [];
        }

        // Procesar properties
        $propertiesArray = is_string($properties) 
            ? array_filter(array_map('trim', explode(',', $properties)))
            : [];

        // Procesar selectedProperties  
        $selectedArray = is_string($selectedProperties) 
            ? array_filter(array_map('trim', explode(',', $selectedProperties)))
            : [];

        return collect($propertiesArray)->map(function ($property, $index) use ($selectedArray) {
            return [
                'property' => $property,
                'is_selected' => in_array($property, $selectedArray),
                'index' => $index
            ];
        })->toArray();
    }
}
