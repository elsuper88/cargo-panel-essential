<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\JsContent;
use RalphJSmit\Filament\RecordFinder\Forms\Components\RecordFinder;
use DefStudio\SearchableInput\Forms\Components\SearchableInput;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\EditAction as TableEditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\View;




class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Action::make('gestionar_notas')
                    ->label('Gestionar Notas')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->modalHeading('Gestión de Notas del Contacto')
                    ->modalDescription('Administra las notas personales de este contacto. Los datos se mantienen solo durante la sesión.')
                    ->modalWidth('5xl')
                    ->modalContent(function () {
                 
                        return view('filament.actions.custom-data-modal');

                    }),
                    
                \Filament\Forms\Components\TextInput::make('nombre')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),
                \Filament\Forms\Components\TextInput::make('apellidos')
                    ->label('Apellidos')
                    ->required()
                    ->maxLength(255),
                \Filament\Forms\Components\TextInput::make('telefono')
                    ->label('Teléfono')
                    ->tel()
                    ->required()
                    ->maxLength(255),
                \Filament\Forms\Components\Repeater::make('correos')
                    ->label('Correos')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('correo')
                            ->label('Correo')
                            ->email()
                            ->required()
                            ->maxLength(255),
                    ])
                    ->defaultItems(1)
                    ->minItems(1)
                    ->maxItems(10)
                    ->reorderable(false)
                    ->itemLabel(fn (array $state): ?string => $state['correo'] ?? null),

                RecordFinder::make('user_id')
                    ->label('Usuario Asignado')
                    ->query(\App\Models\User::query())
                    ->tableColumns([
                        \Filament\Tables\Columns\TextColumn::make('name')
                            ->label('Nombre')
                            ->searchable(),
                        \Filament\Tables\Columns\TextColumn::make('email')
                            ->label('Email')
                            ->searchable(),
                    ])
                    ->tableActions([
                        Action::make("Editar Usuario")
                                ->form([
                                    \Filament\Forms\Components\TextInput::make('email')
                                ]),
                            
                    ])
                    ->openModalActionLabel('Seleccionar Usuario')
                    ->modalDescription('Busca y selecciona un usuario para asignar a este contacto.'),

                SearchableInput::make('ciudad')
                    ->label('Ciudad')
                    ->options([
                        'Madrid' => '[ES] Madrid - España',
                        'Barcelona' => '[ES] Barcelona - España',
                        'Valencia' => '[ES] Valencia - España',
                        'Sevilla' => '[ES] Sevilla - España',
                        'Bilbao' => '[ES] Bilbao - España',
                        'Málaga' => '[ES] Málaga - España',
                        'Murcia' => '[ES] Murcia - España',
                        'Palma' => '[ES] Palma de Mallorca - España',
                        'Las Palmas' => '[ES] Las Palmas de Gran Canaria - España',
                        'Zaragoza' => '[ES] Zaragoza - España',
                        'Alicante' => '[ES] Alicante - España',
                        'Córdoba' => '[ES] Córdoba - España',
                        'Valladolid' => '[ES] Valladolid - España',
                        'Vigo' => '[ES] Vigo - España',
                        'Gijón' => '[ES] Gijón - España',
                    ])
                    ->placeholder('Buscar ciudad...')
                    ->searchUsing(function (string $search) {
                        $ciudades = [
                            'Madrid' => '[ES] Madrid - España',
                            'Barcelona' => '[ES] Barcelona - España',
                            'Valencia' => '[ES] Valencia - España',
                            'Sevilla' => '[ES] Sevilla - España',
                            'Bilbao' => '[ES] Bilbao - España',
                            'Málaga' => '[ES] Málaga - España',
                            'Murcia' => '[ES] Murcia - España',
                            'Palma' => '[ES] Palma de Mallorca - España',
                            'Las Palmas' => '[ES] Las Palmas de Gran Canaria - España',
                            'Zaragoza' => '[ES] Zaragoza - España',
                            'Alicante' => '[ES] Alicante - España',
                            'Córdoba' => '[ES] Córdoba - España',
                            'Valladolid' => '[ES] Valladolid - España',
                            'Vigo' => '[ES] Vigo - España',
                            'Gijón' => '[ES] Gijón - España',
                        ];

                        return collect($ciudades)
                            ->filter(fn ($label, $value) => 
                                str_contains(strtolower($value), strtolower($search)) ||
                                str_contains(strtolower($label), strtolower($search))
                            )
                            ->toArray();
                    }),
                SearchableInput::make('amigo_id')
                    ->label('Amigo')
                    ->placeholder('Buscar contacto...')
                    ->searchUsing(function (string $search, ?\App\Models\Contact $record) {
                        // Solo buscar si hay al menos 2 caracteres para mejorar rendimiento
                       

                        // Excluir el contacto actual de la búsqueda para evitar auto-referencia
                        $query = \App\Models\Contact::query()
                            ->select('id', 'nombre', 'apellidos', 'ciudad', 'telefono')
                            ->where(function ($q) use ($search) {
                                $q->where('nombre', 'like', "%{$search}%")
                                  ->orWhere('apellidos', 'like', "%{$search}%");
                            })
                            ->limit(15);

                        // Si estamos editando un contacto, excluirlo de los resultados
                        if ($record && $record->id) {
                            $query->where('id', '!=', $record->id);
                        }

                        return $query->get()
                            ->mapWithKeys(function (\App\Models\Contact $contact) {
                                $label = "{$contact->nombre} {$contact->apellidos}";
                                if ($contact->ciudad) {
                                    $label .= " - {$contact->ciudad}";
                                }
                                return [$contact->id => $label];
                            })
                            ->toArray();
                    })
                    ->onItemSelected(function ($value, $set) {
                        // Opcional: puedes agregar lógica adicional cuando se selecciona un amigo
                    }),



                ]);
            
     
    }

}
