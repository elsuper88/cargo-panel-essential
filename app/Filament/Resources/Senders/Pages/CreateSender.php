<?php

namespace App\Filament\Resources\Senders\Pages;

use App\Filament\Resources\Senders\SenderResource;
use App\Filament\Resources\Senders\Schemas\SenderForm;
use App\Livewire\AddressTable;
use App\Livewire\PhoneTable;
use App\Traits\DeviceDetection;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\View;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Livewire\Attributes\On;
use Filament\Forms\Components\Hidden;
use Illuminate\Validation\ValidationException;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class CreateSender extends CreateRecord
{
    use DeviceDetection;
    
    protected static string $resource = SenderResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Crear Remitente')
                    ->tabs([
                        Tab::make('Información Básica')
                            ->icon('heroicon-o-information-circle')
                            ->id('sender-basic-info')
                            ->schema([
                                ...SenderForm::configure(Schema::make())->getComponents(),
                                Repeater::make('addresses')
                                    ->extraFieldWrapperAttributes([
                                        'style' => 'display: none;',
                                    ])
                                    ->defaultItems(0)
                                    ->minItems(1)
                                    ->validationMessages([
                                        'min' => 'Debe agregar al menos una dirección',
                                    ])
                                    ->relationship()
                                    ->schema([
                                        Hidden::make('address_no'),
                                        Hidden::make('address'),
                                        Hidden::make('department'),
                                        Hidden::make('city'),
                                        Hidden::make('state'),
                                        Hidden::make('zipcode'),
                                        Hidden::make('country'),
                                        Hidden::make('address_notes'),
                                        Hidden::make('is_primary'),
                                        Hidden::make('user_id'),
                                        Hidden::make('sender_id'),
                                    ])
                                    ->columns(3),

                                Repeater::make('phones')
                                    ->extraFieldWrapperAttributes([
                                        'style' => 'display: none;',
                                    ])
                                    ->defaultItems(0)
                                    ->minItems(1)
                                    ->validationMessages([
                                        'min' => 'Debe agregar al menos un teléfono',
                                    ])
                                    ->relationship()
                                    ->schema([
                                        Hidden::make('number'),
                                        Hidden::make('type'),
                                        Hidden::make('comment'),
                                        Hidden::make('is_primary'),
                                        Hidden::make('user_id'),
                                        Hidden::make('sender_id'),
                                    ])
                                    ->columns(3),

                               
                            ]),
                        
                        Tab::make('Direcciones')
                            ->icon('heroicon-o-map-pin')
                            ->schema([
                                View::make('filament.actions.address-table'),
                            ]),
                        
                        Tab::make('Teléfonos')
                            ->icon('heroicon-o-phone')
                            ->schema([
                                View::make('filament.actions.phone-table'),
                            ]),
                    ])
                    ->persistTab()
                    ->id('sender-tabs')
                    ->vertical(fn() => !static::getDevice()) // Solo vertical en desktop
                    ->contained(false)
                    ->columnSpanFull(),
            ]);
    }

    #[On('addresses-sync')]
    public function onAddressesSync(array $addresses): void
    {
        // Sincroniza solo el Repeater de direcciones, preservando los teléfonos
        $normalized = [];
        foreach ($addresses as $address) {
            $normalized[] = [
                'address_no' => $address['address_no'] ?? null,
                'address' => $address['address'] ?? null,
                'department' => $address['department'] ?? null,
                'city' => $address['city'] ?? null,
                'state' => $address['state'] ?? null,
                'zipcode' => $address['zipcode'] ?? null,
                'country' => $address['country'] ?? null,
                'address_notes' => $address['address_notes'] ?? null,
                'is_primary' => $address['is_primary'] ?? false,
                'user_id' => $address['user_id'] ?? null,
                'sender_id' => $address['sender_id'] ?? null,
            ];
        }
        
        // Obtener el estado actual sin disparar validaciones
        $currentState = $this->data;
        $currentState['addresses'] = $normalized;
        
        $this->form->fill($currentState);
    }

    #[On('phones-sync')]
    public function onPhonesSync(array $phones): void
    {
        // Sincroniza solo el Repeater de teléfonos, preservando las direcciones
        $normalized = [];
        foreach ($phones as $phone) {
            $normalized[] = [
                'number' => $phone['number'] ?? null,
                'type' => $phone['type'] ?? null,
                'comment' => $phone['comment'] ?? null,
                'is_primary' => $phone['is_primary'] ?? false,
                'user_id' => $phone['user_id'] ?? null,
                'sender_id' => $phone['sender_id'] ?? null,
            ];
        }
        
        // Obtener el estado actual sin disparar validaciones
        $currentState = $this->data;
        $currentState['phones'] = $normalized;
        
        $this->form->fill($currentState);
    }

    // Justificar botones del formulario en general a la derecha
    public function getFormActionsAlignment(): string
    {
        return 'right';
    }

    public function canCreateAnother(): bool
    {
        return false;
    }

    protected function onValidationError(ValidationException $exception): void
    {
        Notification::make()
            ->title($exception->getMessage())
            ->danger()
            ->send();
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()
            ->label('Crear Remitente')
            ->icon('gmdi-save-o');
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()
            ->label('Cancelar')
            ->icon('heroicon-o-x-mark');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->icon('heroicon-o-check-circle')
            ->title('Remitente creado')
            ->body('El remitente ha sido creado satisfactoriamente.');
    }

    protected function afterCreate(): void
    {
       //Db notification after save
       $user = Auth::user();

       Notification::make()
            ->success()
            ->icon('heroicon-o-check-circle')
            ->title("{$user->name} creó el remitente.")
            ->body('El remitente ID #' . str_pad(intval($this->getRecord()->id), 4, '0', STR_PAD_LEFT) .' ha sido creado satisfactoriamente.')
            ->actions([
                Action::make('view')
                    ->button()
                    ->label('Ver remitente')
                    ->icon('heroicon-o-eye')
                    ->link()
                    ->url($this->getResource()::getUrl('edit', ['record' => $this->getRecord()]), shouldOpenInNewTab: true),
            ])
            ->sendToDatabase(User::all());
    }

}
