<?php

namespace App\Filament\Infolists\Components;

use Filament\Infolists\Components\Entry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Support\Enums\FontWeight;
use Filament\Infolists\Components\IconEntry;

class PropertiesDisplayEntry extends Entry
{
    protected string $view = 'filament.infolists.components.properties-display-entry';

    public static function make(?string $name = null): static
    {
        return parent::make($name);
    }

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function getViewData(): array
    {
        $data = parent::getViewData();
        
        $data['repeatableEntry'] = $this->getRepeatableEntry();
        
        return $data;
    }

    protected function getRepeatableEntry(): RepeatableEntry
    {
    $entry = RepeatableEntry::make('propiedades')
            ->hiddenLabel()
            ->state(function ($get) {
                $properties = $get('properties');
                $selectedProperties = $get('selected_properties');

                if (!$properties) {
                    return [];
                }

                $propsArr = is_string($properties) ? array_map('trim', explode(',', $properties)) : (array)$properties;
                $selectedArr = $selectedProperties ? (is_string($selectedProperties) ? array_map('trim', explode(',', $selectedProperties)) : (array)$selectedProperties) : [];

                return collect($propsArr)->map(fn($prop, $i) => [
                    'property' => $prop,
                    'is_selected' => in_array($prop, $selectedArr),
                    'index' => $i
                ])->toArray();
            })
            ->columns(2)
            ->contained(false)
            ->schema([
                IconEntry::make('is_selected')
                    ->hiddenLabel()
                    ->icon(fn ($state) => $state ? 'gmdi-check-box-r' : 'gmdi-check-box-outline-blank')
                    ->color(fn ($state) => $state ? 'primary' : 'gray'),
                TextEntry::make('property')
                    ->hiddenLabel()
                    ->weight(FontWeight::SemiBold)
            ]);
            
        // Configurar el contenedor y registro cuando estén disponibles
        if ($this->hasContainer()) {
            $entry->container($this->getContainer());
        }

        return $entry;
    }

    protected function hasContainer(): bool
    {
        try {
            return $this->getContainer() !== null;
        } catch (\Throwable) {
            return false;
        }
    }

    protected function hasRecord(): bool
    {
        try {
            return $this->getRecord() !== null;
        } catch (\Throwable) {
            return false;
        }
    }
}
