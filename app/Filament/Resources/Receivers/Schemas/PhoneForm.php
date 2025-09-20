<?php

namespace App\Filament\Resources\Receivers\Schemas;

use Filament\Forms\Form;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;

class PhoneForm
{
    public static function getSchema(): array
    {
        return [
            Grid::make(3)->schema([
                TextInput::make('number')
                    ->label('Teléfono')
                    ->required()
                    ->validationMessages([
                      'required' => 'El número de telefón es requerido',
                    ])
                    ->mask(fn () => '+1 (999) 999-9999')
                    ->placeholder('Número de teléfono')
                    ->columnSpan(2),

                Select::make('type')
                    ->placeholder('Seleccione el tipo')
                    ->label('Tipo')
                    ->native(false)
                    ->reactive()
                    ->options([
                        'movil'       => 'Movil',
                        'residencial' => 'Residencial',
                        'trabajo'     => 'Trabajo',
                    ])
                    ->selectablePlaceholder(false)
                    ->default('movil')
                    ->columnSpan(1),
            ])->extraAttributes(['class' => 'customgap']),

            Textarea::make('comment')
                ->label('Comentarios y notas')
                ->placeholder('Tocar antes de entrar...')
                ->columnSpanFull(),

            Toggle::make('is_primary')
                ->label('Establecer como teléfono principal'),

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
        ];
    }
}
