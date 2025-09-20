<?php

namespace App\Livewire;

use Livewire\Component;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Filament\Resources\Senders\Schemas\PhoneForm;
use Filament\Notifications\Notification;
use App\Models\User;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\View\View;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ActionGroup;

class PhoneTable extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;
    
    public $data = [];
    public $nextId = 1;

    public function mount()
    {
        // Datos iniciales vacíos
        $this->data = [];
        $this->nextId = 1;
    }

    public function createRecord(array $data)
    {
        $data['id'] = $this->nextId;
        $this->data[$this->nextId] = $data;
        $this->nextId++;
        
        // Enviar notificación a todos los usuarios cuando se crea un teléfono
        
            Notification::make()
                ->title('Nuevo Teléfono Creado')
                ->body("Se ha agregado satisfactoriamente el teléfono")
                ->icon('heroicon-o-phone')
                ->iconColor('info')
                ->send();

        // Notificar al padre (página CreateSender) para sincronizar el Repeater "phones"
        // Eventos específicos y snapshot completo para mantener sincronizado el Repeater
        $this->dispatch('phone-added', phone: $data);
        $this->dispatch('phones-sync', phones: array_values($this->data));
        
        // Actualizar la tabla para mostrar los nuevos datos con delay
        $this->js('$wire.refrescar();');
    }

    public function updateRecord(array $data, array $record)
    {
        $this->data[$record['id']] = array_merge($record, $data);
        
        Notification::make()
            ->title('Teléfono actualizado')
            ->success()
            ->send();

        // Eventos de actualización y snapshot completo
        $this->dispatch('phone-updated', phone: $this->data[$record['id']]);
        $this->dispatch('phones-sync', phones: array_values($this->data));
        
        // Actualizar la tabla para mostrar los datos actualizados con delay
        $this->js('$wire.refrescar();');
    }

    public function deleteRecord(array $record)
    {
        unset($this->data[$record['id']]);
        
        Notification::make()
            ->title('Teléfono eliminado')
            ->success()
            ->send();

        // Evento de eliminación y snapshot completo
        $this->dispatch('phone-deleted', id: $record['id']);
        $this->dispatch('phones-sync', phones: array_values($this->data));
        
        // Actualizar la tabla para mostrar los datos actualizados con delay
        $this->js('$wire.refrescar();');
    }

    public function getData()
    {
        return $this->data;
    }

    public function refrescar()
    {
        $this->dispatch('refreshTable');
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): array => $this->data)
            ->columns([
                TextColumn::make('number')
                    ->label('Número')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'movil' => 'success',
                        'residencial' => 'info',
                        'trabajo' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'movil' => 'Móvil',
                        'residencial' => 'Residencial',
                        'trabajo' => 'Trabajo',
                        default => ucfirst($state),
                    }),
                TextColumn::make('comment')
                    ->label('Comentario')
                    ->limit(35, end: '...')
                    ->placeholder('N/A')
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                
                        if (strlen($state) <= $column->getCharacterLimit()) {
                            return null;
                        }
                
                        // Only render the tooltip if the column contents exceeds the length limit.
                        return $state;
                    }),
                TextColumn::make('is_primary')
                    ->label('Primario')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray')
                    ->formatStateUsing(fn ($state) => $state ? 'Sí' : 'No')
                    ->icon(fn ($state) => $state ? 'tabler-toggle-right' : 'tabler-toggle-left'),

            ])
            ->recordActions([

                Action::make('view')
                    ->label('Ver')
                    ->color('gray')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Ver teléfono')
                    ->modalWidth('md')
                    ->modalCloseButton(true)
                    ->modalSubmitAction(false)
                    ->fillForm(fn (array $record): array => $record)
                    ->schema(PhoneForm::getSchema())
                    ->disabledForm(),

                ActionGroup::make([
                    
                    Action::make('edit')
                        ->label('Editar')
                        ->icon('heroicon-c-pencil-square')
                        ->modalHeading('Editar teléfono')
                        ->modalWidth('xl')
                        ->modalCloseButton(true)
                        ->modalCancelActionLabel('Cancelar')
                        ->modalSubmitActionLabel('Guardar')
                        ->successNotification(null)
                        ->fillForm(fn (array $record): array => $record)
                        ->schema(PhoneForm::getSchema())
                        ->action(function (array $data, array $record, $livewire): void {
                            $this->updateRecord($data, $record);
                        }),
                    
                    Action::make('delete')
                        ->label('Eliminar')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('¿Eliminar teléfono?')
                        ->modalDescription('Esta acción no se puede deshacer.')
                        ->modalSubmitActionLabel('Sí, eliminar')
                        ->modalCancelActionLabel('Cancelar')
                        ->successNotification(null)
                        ->action(function (array $record): void {
                            $this->deleteRecord($record);
                        }),
                ])
            ])
            ->toolbarActions([
                Action::make('create')
                    ->label('Agregar teléfono')
                    ->icon('heroicon-o-plus')
                    ->modalHeading('Agregar nuevo teléfono')
                    ->modalWidth('xl')
                    ->modalCloseButton(true)
                    ->modalSubmitActionLabel('Agregar')
                    ->successNotification(null)
                    ->schema(PhoneForm::getSchema())
                    ->action(function (array $data, $livewire): void {
                        $this->createRecord($data);
                    }),
            ])
            ->selectable(false)
            ->emptyStateHeading('No hay teléfonos')
            ->emptyStateDescription('Agrega el primer teléfono para este remitente.')
            ->emptyStateIcon('heroicon-o-phone');
    }

    public function render(): View
    {
        return view('livewire.phone-table');
    }
}
