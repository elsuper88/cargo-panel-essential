<?php

namespace App\Filament\Resources\Senders\Pages;

use App\Filament\Resources\Senders\SenderResource;
use App\Filament\Resources\Senders\Schemas\SenderForm;
use App\Livewire\AddressTable;
use App\Livewire\PhoneTable;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\View;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class CreateSender extends CreateRecord
{
    protected static string $resource = SenderResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Crear Remitente')
                    ->tabs([
                        Tab::make('Información Básica')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                ...SenderForm::configure(Schema::make())->getComponents(),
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
                    ->vertical()
                    ->contained(false)
                    ->columnSpanFull(),
            ]);
    }

    protected function handleRecordCreation(array $data): Model
    {
        // Obtener datos de las tablas
        $addressData = app(AddressTable::class)->getData();
        $phoneData = app(PhoneTable::class)->getData();

        // Crear el remitente principal
        $sender = static::getModel()::create($data);

        // Crear las direcciones relacionadas
        foreach ($addressData as $address) {
            $sender->addresses()->create([
                'street' => $address['street'],
                'city' => $address['city'],
                'state' => $address['state'],
                'zip_code' => $address['zip_code'],
                'country' => $address['country'],
                'type' => $address['type'],
            ]);
        }

        // Crear los teléfonos relacionados
        foreach ($phoneData as $phone) {
            $sender->phones()->create([
                'number' => $phone['number'],
                'type' => $phone['type'],
                'is_primary' => $phone['is_primary'] ?? false,
            ]);
        }

        return $sender;
    }
}
