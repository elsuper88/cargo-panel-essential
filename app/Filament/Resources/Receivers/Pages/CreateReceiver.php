<?php

namespace App\Filament\Resources\Receivers\Pages;

use App\Filament\Resources\Receivers\ReceiverResource;
use App\Filament\Resources\Receivers\Schemas\ReceiverForm;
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


class CreateReceiver extends CreateRecord
{
    use DeviceDetection;
    
    protected static string $resource = ReceiverResource::class;
    public int $senderId;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Crear Receptor')
                    ->tabs([
                        Tab::make('Información Básica')
                            ->icon('heroicon-o-information-circle')
                            ->id('receiver-basic-info')
                            ->schema([
                                ...ReceiverForm::configure(Schema::make())->getComponents(),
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
                                        Hidden::make('receiver_id'),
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
                                        Hidden::make('receiver_id'),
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
                    ->id('receiver-tabs')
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
                'receiver_id' => $address['receiver_id'] ?? null,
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
                'receiver_id' => $phone['receiver_id'] ?? null,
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
            ->label('Crear Receptor')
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
            ->title('Receptor creado')
            ->body('El receptor ha sido creado satisfactoriamente.');
    }

    protected function afterCreate(): void
    {
       //Db notification after save
       $user = Auth::user();

       Notification::make()
            ->success()
            ->icon('heroicon-o-check-circle')
            ->title("{$user->name} creó el receptor.")
            ->body('El receptor ID #' . str_pad(intval($this->getRecord()->id), 4, '0', STR_PAD_LEFT) .' ha sido creado satisfactoriamente.')
            ->actions([
                Action::make('view')
                    ->button()
                    ->label('Ver receptor')
                    ->icon('heroicon-o-eye')
                    ->link()
                    ->url($this->getResource()::getUrl('edit', ['record' => $this->getRecord()]), shouldOpenInNewTab: true),
            ])
            ->sendToDatabase(User::all());
    }

    public function mount(): void
    {
        $this->senderId = (int) request()->query('sender');
        $this->form->fill();

    }

    public function getBreadcrumbs(): array
    {
        $sender = \App\Models\Sender::find($this->senderId);
        $idFormatted = "";

        $senderName = sprintf(
            '%s %s %s',
            $idFormatted,
            $sender->fname,
            $sender->lname,
        );

        return [
            '/senders'  => 'Remitentes',
            '/senders/' . $sender->id . '/edit'          => $senderName,
            '/receivers/create' => 'Crear receptor',
        ];
    }

}
