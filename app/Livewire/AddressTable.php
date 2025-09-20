<?php

namespace App\Livewire;

use Livewire\Component;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Filament\Resources\Senders\Schemas\AddressForm;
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
use Illuminate\Support\Str;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Support\Enums\TextSize;


class AddressTable extends Component implements HasActions, HasSchemas, HasTable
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
        
        // Enviar notificación a todos los usuarios cuando se crea una dirección
        $addressText = trim(($data['address_no'] ?? '') . ' ' . ($data['address'] ?? '') . ' ' . ($data['department'] ?? ''));
        
            Notification::make()
                ->title('Nueva Dirección Creada')
                ->body("Se ha agregado satisfactoriamente la dirección")
                ->iconColor('warning')
                ->icon('heroicon-o-map-pin')
                ->send();

        // Notificar al padre (página CreateSender) para sincronizar el Repeater "addresses"
        // Eventos específicos y snapshot completo para mantener sincronizado el Repeater
        $this->dispatch('address-added', address: $data);
        $this->dispatch('addresses-sync', addresses: array_values($this->data));
        
        // Actualizar la tabla para mostrar los nuevos datos con delay
        $this->js('$wire.refrescar();');
    }

    public function updateRecord(array $data, array $record)
    {
        $this->data[$record['id']] = array_merge($record, $data);
        
        Notification::make()
            ->title('Dirección actualizada')
            ->success()
            ->send();

        // Eventos de actualización y snapshot completo
        $this->dispatch('address-updated', address: $this->data[$record['id']]);
        $this->dispatch('addresses-sync', addresses: array_values($this->data));
        
        // Actualizar la tabla para mostrar los datos actualizados con delay
        $this->js('$wire.refrescar();');
    }

    public function deleteRecord(array $record)
    {
        unset($this->data[$record['id']]);
        
        Notification::make()
            ->title('Dirección eliminada')
            ->success()
            ->send();

        // Evento de eliminación y snapshot completo
        $this->dispatch('address-deleted', id: $record['id']);
        $this->dispatch('addresses-sync', addresses: array_values($this->data));
        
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
            ->records(function (): array {
                $records = array_values($this->data);
                $search = method_exists($this, 'getTableSearch') ? (string) $this->getTableSearch() : '';
                if (! $search) {
                    return $records;
                }

                $searchLower = Str::lower($search);
                return array_values(array_filter($records, function (array $record) use ($searchLower) {
                    $haystack = implode(' ', [
                        $record['address_no'] ?? '',
                        $record['address'] ?? '',
                        $record['department'] ?? '',
                        $record['zipcode'] ?? '',
                        $record['city'] ?? '',
                        $record['state'] ?? '',
                        $record['country'] ?? '',
                        $record['address_notes'] ?? '',
                    ]);
                    return Str::contains(Str::lower($haystack), $searchLower);
                }));
            })
            ->recordTitleAttribute('address')
            ->columns([
                TextColumn::make('address')
                    ->label('Dirección del domicilio')
                    ->searchable()
                    ->wrap()
                    ->formatStateUsing(function (array $record) {
                        $parts = [];
                        
                        if (!empty($record['address_no'])) {
                            $parts[] = $record['address_no'];
                        }
                        
                        if (!empty($record['address'])) {
                            $parts[] = $record['address'];
                        }
                        
                        if (!empty($record['department'])) {
                            $parts[] = $record['department'];
                        }
                        
                        if (!empty($record['city'])) {
                            $parts[] = $record['city'];
                        }
                        
                        if (!empty($record['state'])) {
                            $parts[] = $record['state'];
                        }
                        
                        if (!empty($record['zipcode'])) {
                            $parts[] = $record['zipcode'];
                        }
                        
                        if (!empty($record['country'])) {
                            $parts[] = $record['country'];
                        }
                        
                        return implode(', ', array_filter($parts)) ?: 'N/A';
                    })
                    ->placeholder('N/A'),

                TextColumn::make('zipcode')
                    ->badge()
                    ->color('warning')
                    ->searchable()
                    ->label('Código Postal'),

                TextColumn::make('is_primary')
                    ->label('Primaria')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray')
                    ->formatStateUsing(fn ($state) => $state ? 'Sí' : 'No')
                    ->icon(fn ($state) => $state ? 'tabler-toggle-right' : 'tabler-toggle-left'),

                TextColumn::make('address_notes')
                    ->label('Comentario')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('view')
                        ->label('Ver')
                        ->icon('heroicon-o-eye')
                        ->modalHeading('Ver dirección')
                        ->modalWidth('md')
                        ->modalCloseButton(true)
                        ->modalSubmitAction(false)
                        ->fillForm(fn (array $record): array => $record)
                        ->schema(AddressForm::getSchema())
                        ->disabledForm(),
                    
                    Action::make('edit')
                        ->label('Editar')
                        ->icon('heroicon-c-pencil-square')
                        ->modalHeading('Editar dirección')
                        ->modalWidth('md')
                        ->modalCloseButton(true)
                        ->modalCancelActionLabel('Cancelar')
                        ->modalSubmitActionLabel('Guardar')
                        ->successNotification(null)
                        ->fillForm(fn (array $record): array => $record)
                        ->schema(AddressForm::getSchema())
                        ->action(function (array $data, array $record, $livewire): void {
                            $this->updateRecord($data, $record);
                        }),
                    
                    Action::make('delete')
                        ->label('Eliminar')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('¿Eliminar dirección?')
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
                    ->successNotification(null)
                    ->label('Agregar dirección')
                    ->icon('heroicon-o-plus')
                    ->modalHeading('Agregar nueva dirección')
                    ->modalWidth('md')
                    ->modalCloseButton(true)
                    ->modalSubmitActionLabel('Agregar')
                    ->schema(AddressForm::getSchema())
                    ->action(function (array $data): void {
                        $this->createRecord($data);
                    }),
  
            ])
            ->selectable(false)
            ->emptyStateHeading('No hay direcciones')
            ->emptyStateDescription('Agrega la primera dirección para este remitente.')
            ->emptyStateIcon('heroicon-o-map-pin');
    }

    public function render(): View
    {
        return view('livewire.address-table');
    }
}
