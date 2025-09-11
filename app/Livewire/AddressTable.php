<?php

namespace App\Livewire;

use Livewire\Component;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Filament\Resources\Senders\Schemas\AddressForm;
use Filament\Notifications\Notification;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\View\View;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;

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
        
        Notification::make()
            ->title('Nueva dirección agregada')
            ->success()
            ->send();
    }

    public function updateRecord(array $data, array $record)
    {
        $this->data[$record['id']] = array_merge($record, $data);
        
        Notification::make()
            ->title('Dirección actualizada')
            ->success()
            ->send();
    }

    public function deleteRecord(array $record)
    {
        unset($this->data[$record['id']]);
        
        Notification::make()
            ->title('Dirección eliminada')
            ->success()
            ->send();
    }

    public function getData()
    {
        return $this->data;
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): array => $this->data)
            ->columns([
                TextColumn::make('address')
                    ->label('Dirección')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('city')
                    ->label('Ciudad')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('state')
                    ->label('Estado')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('zipcode')
                    ->label('Código Postal')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('country')
                    ->label('País')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('is_primary')
                    ->label('Principal')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Sí' : 'No'),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Editar')
                    ->icon('heroicon-o-pencil')
                    ->modalHeading('Editar dirección')
                    ->modalWidth('md')
                    ->modalCloseButton(true)
                    ->modalCancelActionLabel('Cancelar')
                    ->modalSubmitActionLabel('Guardar')
                    ->fillForm(fn (array $record): array => $record)
                    ->schema(AddressForm::getSchema())
                    ->action(function (array $data, array $record, $livewire): void {
                        $this->updateRecord($data, $record);
                    }),
               
            ])
            ->toolbarActions([
                Action::make('create')
                    ->label('Agregar dirección')
                    ->icon('heroicon-o-plus')
                    ->modalHeading('Agregar nueva dirección')
                    ->modalWidth('md')
                    ->modalCloseButton(true)
                    ->modalSubmitActionLabel('Agregar')
                    ->schema(AddressForm::getSchema())
                    ->action(function (array $data, $livewire): void {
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
