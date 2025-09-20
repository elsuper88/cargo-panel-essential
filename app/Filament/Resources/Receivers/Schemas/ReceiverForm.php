<?php

namespace App\Filament\Resources\Receivers\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;
use App\Models\Sender;

class ReceiverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos')
                    ->columnSpanFull()
                    ->description('Por favor rellene la información del Receptor')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('fname')
                                ->required()
                                ->label('Nombre')
                                ->placeholder('Jhon')
                                ->validationMessages([
                                    'required' => 'El nombre es requerido',
                                ]),
                            TextInput::make('lname')
                                ->required()
                                ->placeholder('Doe')
                                ->label('Apellidos')
                                ->validationMessages([
                                    'required' => 'Los apellidos son requeridos',
                                ]),
                        ])->columnSpanFull(),
                
                        Grid::make(2)->schema([
                            Hidden::make('sender_id')->default(request()->get('sender'))->visible(fn () => request()->has('sender')),

                            Select::make('document_type')
                                ->reactive()
                                ->partiallyRenderComponentsAfterStateUpdated(['document_number'])
                                ->placeholder('Seleccione el tipo de identificación')
                                ->label('Tipo de identificación')
                                ->native(false)
                                ->options([
                                    'cedula'     => 'Cédula',
                                    'pasaporte'  => 'Pasaporte',
                                    'social'     => 'Social Security Number (SSN)',
                                ]),
                
                            TextInput::make('document_number')
                                ->maxLength(255)
                                ->placeholder('000-0000000-0')
                                ->required(fn (callable $get) => $get('document_type'))
                                ->label('Número de identificación')
                                ->visibleJs(<<<'JS'
                                  $get('document_type') ? true : false
                                JS)
                                ->default(null)
                                ->validationMessages([
                                    'required' => 'El número de identificación es requerido',
                                ]),
                
                            TextInput::make('email')
                                ->email()
                                ->placeholder('jhon@prueba.com')
                                ->label('Correo')
                                ->maxLength(255),
                        ])->columnSpanFull(),

                        Textarea::make('notes')
                            ->label('Notas')
                            ->columnSpanFull(),

                        Toggle::make('newsletter')
                            ->label('Boletín')
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }
}
