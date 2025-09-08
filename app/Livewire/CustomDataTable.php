<?php

namespace App\Livewire;

use Livewire\Component;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\View\View;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Support\Enums\Width;
use Filament\Schemas\JsContent;





class CustomDataTable extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;
    
    public $data = [];
    public $nextId = 1;
    public $nombreContacto = 'Sin nombre';

    public function mount()
    {
       $this->dispatch('inicio'); 
       // $this->nombreContacto = $nombreContacto;
        
        // Datos iniciales de ejemplo
        $this->data = [
            1 => [
                'id' => 1,
                'titulo' => 'Primera reunión',
                'descripcion' => 'Notas de la primera reunión con el cliente',
                'fecha' => '2024-01-15',
                'prioridad' => 'alta',
                'estado' => 'completada'
            ],
            2 => [
                'id' => 2,
                'titulo' => 'Seguimiento',
                'descripcion' => 'Recordar contactar en 30 días',
                'fecha' => '2024-01-20',
                'prioridad' => 'media',
                'estado' => 'pendiente'
            ],
            3 => [
                'id' => 3,
                'titulo' => 'Propuesta comercial',
                'descripcion' => 'Enviar propuesta de servicios',
                'fecha' => '2024-01-25',
                'prioridad' => 'alta',
                'estado' => 'en_progreso'
            ]
        ];
        $this->nextId = 4;
    }


    public function createRecord(array $data)
    {
        $data['id'] = $this->nextId;
        $this->data[$this->nextId] = $data;
        $this->nextId++;
        
        Notification::make()
            ->title('Nueva nota creada')
            ->success()
            ->send();
    }

    public function updateRecord(array $data, array $record)
    {
        $this->data[$record['id']] = array_merge($record, $data);
        
        Notification::make()
            ->title('Nota actualizada')
            ->success()
            ->send();
    }

    public function deleteRecord(array $record)
    {
        unset($this->data[$record['id']]);
        
        Notification::make()
            ->title('Nota eliminada')
            ->success()
            ->send();
    }


    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): array => $this->data)
            ->columns([
                TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('descripcion')
                    ->label('Descripción')
                    ->limit(50)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),
                TextColumn::make('fecha')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('prioridad')
                    ->label('Prioridad')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'alta' => 'danger',
                        'media' => 'warning',
                        'baja' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('estado')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completada' => 'success',
                        'en_progreso' => 'warning',
                        'pendiente' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('_', ' ', $state))),
            ])
            ->recordActions([
                Action::make('edit')
                    ->modalHeading('Editar nota')
                    ->modalWidth('md')
                    ->modalCloseButton(true)
                    ->modalCancelActionLabel('Cancelar')
                    ->modalSubmitActionLabel('Guardar')
                    ->fillForm(fn (array $record): array => $record)
                    ->schema([
                        TextInput::make('titulo')
                            ->label('Título')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('descripcion')
                            ->label('Descripción')
                            ->rows(3)
                            ->maxLength(1000),
                        DatePicker::make('fecha')
                            ->label('Fecha')
                            ->required(),
                        Select::make('prioridad')
                            ->label('Prioridad')
                            ->options([
                                'baja' => 'Baja',
                                'media' => 'Media',
                                'alta' => 'Alta',
                            ])
                            ->required(),
                        Select::make('estado')
                            ->label('Estado')
                            ->options([
                                'pendiente' => 'Pendiente',
                                'en_progreso' => 'En Progreso',
                                'completada' => 'Completada',
                            ])
                            ->required(),
                    ])
                    ->action(function (array $data, array $record, $livewire): void {
                        $this->updateRecord($data, $record);
                    }),
                
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Crear nota')
                    ->modalHeading('Crear nota')
                    ->modalWidth('md')
                    ->modalCloseButton(true)
                    ->modalSubmitActionLabel('Guardar')
                    ->schema([
                        TextInput::make('titulo')
                            ->label('Título')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('descripcion')
                            ->label('Descripción')
                            ->rows(3)
                            ->maxLength(1000),
                        DatePicker::make('fecha')
                            ->label('Fecha')
                            ->required(),
                        Select::make('prioridad')
                            ->label('Prioridad')
                            ->options([
                                'baja' => 'Baja',
                                'media' => 'Media',
                                'alta' => 'Alta',
                            ])
                            ->required(),
                        Select::make('estado')
                            ->label('Estado')
                            ->options([
                                'pendiente' => 'Pendiente',
                                'en_progreso' => 'En Progreso',
                                'completada' => 'Completada',
                            ])
                            ->required(),
                    ])
                    ->action(function (array $data, $livewire): void {
                        $this->createRecord($data);
                    }),
            ])
            ->selectable(false)
            ->heading(JsContent::make(<<<'JS'
                  (document.querySelector("#form\\.nombre").value) + " " + (document.querySelector("#form\\.apellidos").value);
                JS
            ))
            ->emptyStateHeading('No hay notas')
            ->emptyStateDescription('Crea tu primera nota para este contacto.')
            ->emptyStateIcon('heroicon-o-document-text');
    }

    public function render(): View
    {
        return view('livewire.custom-data-table');
    }
}
