<?php

namespace App\Filament\Resources\Receivers\Schemas;

use Filament\Forms\Form;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;

class AddressForm
{
    public static function getSchema(): array
    {
        return [
            Grid::make(3)->schema([
                TextInput::make('address_no')
                    ->placeholder('123')
                    ->label('No. domicilio')
                    ->columnSpan(1),

                TextInput::make('address')
                    ->required()
                    ->placeholder('Calle prueba 123')
                    ->label('Dirección del domicilio')
                    ->columnSpan(2),
            ])->extraAttributes(['class' => 'customgap']),

            Grid::make(3)->schema([
                TextInput::make('department')
                    ->label('Apt/Suite/Other')
                    ->placeholder('Apt 234')
                    ->columnSpan(1),

                TextInput::make('city')
                    ->required()
                    ->placeholder('New Ashford')
                    ->label('Ciudad')
                    ->columnSpan(1),

                TextInput::make('state')
                    ->required()
                    ->placeholder('New York')
                    ->label('Estado')
                    ->columnSpan(1),
            ])->extraAttributes(['class' => 'customgap']),

            Grid::make(3)->schema([
                TextInput::make('zipcode')
                    ->placeholder('12345')
                    ->label('Código Postal')
                    ->columnSpan(1),

                TextInput::make('country')
                    ->required()
                    ->placeholder('USA')
                    ->label('Pais')
                    ->columnSpan(2),
            ])->extraAttributes(['class' => 'customgap']),

            Textarea::make('address_notes')
                ->label('Comentarios y notas')
                ->placeholder('Tocar antes de entrar...')
                ->columnSpanFull(),

            Hidden::make('user_id')
                ->hidden(fn (string $operation): bool => $operation === 'edit')
                ->default(auth()->user()->id),

            Hidden::make('receiver_id')
                ->hidden(fn (string $operation): bool => $operation === 'edit')
                ->default(function ($livewire) {
                    if (method_exists($livewire, 'getOwnerRecord')) {
                        return $livewire->getOwnerRecord()->getKey();
                    }
                }),

            Toggle::make('is_primary')
                ->label('Primaria')
                ->default(false),
        ];
    }
}
