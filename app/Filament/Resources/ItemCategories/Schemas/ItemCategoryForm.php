<?php

namespace App\Filament\Resources\ItemCategories\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Components\Grid;

class ItemCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            
            ->components([
                Grid::make(2)
                 ->columnSpanFull()
                 ->schema([
                TextInput::make('name')
                    ->required()
                    ->label('Nombre')
                    ->placeholder('Escriba el nombre de la categoría')
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->columnSpanFull()
                    ->placeholder('Describa la categoría aqui')
                    ->label('Descripción'),

                    Hidden::make('status_id')
                        ->default(1),
                ]),
            ]);
    }
}
