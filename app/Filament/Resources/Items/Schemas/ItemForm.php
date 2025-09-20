<?php

namespace App\Filament\Resources\Items\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Components\Group;

class ItemForm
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
                            ->placeholder('Tanque Azul Marino...')
                            ->maxLength(255),

                        TextInput::make('price')
                            ->label('Precio')
                            ->numeric()
                            ->placeholder('00,000.00')
                            ->prefix('$'),

                        Select::make('category_id')
                            ->label('Categoría')
                            ->relationship('category', 'name')
                            ->placeholder('Seleccionar forma de pago')
                            ->default(1)
                            ->selectablePlaceholder(false)
                            ->native(false),

                        Toggle::make('addproperties')
                            ->onColor('success')
                            ->offColor('danger')
                            ->inline(false)
                            ->live(debounce: 0)
                            ->partiallyRenderComponentsAfterStateUpdated(['properties'])
                            ->label('Agregar propiedades?'),

                        TagsInput::make('properties')
                            ->label('Propiedades')
                            ->hiddenJs(<<<'JS'
                               $get('addproperties') === false
                            JS)
                            ->required(fn ($get) => $get('addproperties'))
                            ->columnSpanFull()
                            ->placeholder('Escriba propiedades del articulo (Separadas por comas)')
                            ->hintIcon('heroicon-o-question-mark-circle', tooltip: 'Estas propiedades, separadas por comas, permitirán que al seleccionar el artículo, la descripción se convierta en opciones seleccionables. De este modo, será mucho más fácil y rápido definir el estado del artículo de forma precisa y visual.')
                            ->splitKeys(['Tab', ','])
                            ->separator(','),
                    ]),

                Textarea::make('description')
                    ->label('Descripción')
                    ->placeholder('Describa el artículo aqui...')
                    ->columnSpanFull()
                    ->hiddenJs(<<<'JS'
                        $get('addproperties') === true
                    JS),

                Group::make([
                    Section::make()
                        ->heading('Dimensiones')
                        ->collapsible()
                        ->collapsed()
                        ->icon('tabler-arrow-autofit-width')
                        ->compact()
                        ->schema([
                            Select::make('size_unit')
                                ->placeholder('Metros')
                                ->label('Unidad de medida')
                                ->native(false)
                                ->options([
                                    'centimetros' => 'Centimetros',
                                    'metros' => 'Metros',
                                    'pulgadas' => 'Pulgadas',
                                    'pies' => 'Pies',
                                ]),

                            Grid::make(2)->schema([
                                TextInput::make('length')
                                    ->label('Largo')
                                    ->placeholder('43.4')
                                    ->numeric(),

                                TextInput::make('width')
                                    ->label('Ancho')
                                    ->numeric()
                                    ->placeholder('23'),

                                TextInput::make('height')
                                    ->label('Alto')
                                    ->numeric()
                                    ->placeholder('73.1'),

                                TextInput::make('depth')
                                    ->label('Profundidad')
                                    ->numeric()
                                    ->placeholder('90'),
                            ])
                            ->extraAttributes(['class' => 'customgap'])
                            ->columns(['default' => 2]),
                        ]),

                    Section::make()
                        ->heading('Peso')
                        ->collapsible()
                        ->collapsed()
                        ->icon('heroicon-s-cube')
                        ->compact()
                        ->schema([
                            Select::make('weight_unit')
                                ->placeholder('Metros')
                                ->label('Unidad de peso')
                                ->native(false)
                                ->options([
                                    'libra' => 'Libras',
                                    'kilogramos' => 'Kilogramos',
                                    'onzas' => 'Onzas',
                                    'gramos' => 'Gramos',
                                    'toneladas' => 'Toneladas',
                                ]),

                            TextInput::make('weight')
                                ->label('Peso')
                                ->numeric(),
                        ]),
                ])
                ->columnSpanFull()
                ->relationship('measures',
                    condition: fn (?array $state): bool => filled($state['size_unit']) || filled($state['weight_unit']),
                ),
                Toggle::make('nestable')
                    ->onColor('success')
                    ->offColor('danger')
                    ->label('Puede agregarse a otro articulo?')
                    ->hidden(),

                Hidden::make('user_id')
                    ->hidden(fn (string $operation): bool => $operation === 'edit')
                    ->default(auth()->user()->id),

                Hidden::make('status_id')
                    ->hidden(fn (string $operation): bool => $operation === 'edit')
                    ->default(1)
            ]);
    }
}
