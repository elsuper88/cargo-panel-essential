<?php

namespace App\Livewire;

use Livewire\Component;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Filament\Resources\Senders\Schemas\PhoneForm;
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
        
        Notification::make()
            ->title('Nuevo teléfono agregado')
            ->success()
            ->send();
    }

    public function updateRecord(array $data, array $record)
    {
        $this->data[$record['id']] = array_merge($record, $data);
        
        Notification::make()
            ->title('Teléfono actualizado')
            ->success()
            ->send();
    }

    public function deleteRecord(array $record)
    {
        unset($this->data[$record['id']]);
        
        Notification::make()
            ->title('Teléfono eliminado')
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
                    ->modalHeading('Editar teléfono')
                    ->modalWidth('md')
                    ->modalCloseButton(true)
                    ->modalCancelActionLabel('Cancelar')
                    ->modalSubmitActionLabel('Guardar')
                    ->fillForm(fn (array $record): array => $record)
                    ->schema(PhoneForm::getSchema())
                    ->action(function (array $data, array $record, $livewire): void {
                        $this->updateRecord($data, $record);
                    }),
               
            ])
            ->toolbarActions([
                Action::make('create')
                    ->label('Agregar teléfono')
                    ->icon('heroicon-o-plus')
                    ->modalHeading('Agregar nuevo teléfono')
                    ->modalWidth('md')
                    ->modalCloseButton(true)
                    ->modalSubmitActionLabel('Agregar')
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
