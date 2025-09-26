<?php

namespace App\Filament\Resources\Pickups\Pages;

use App\Filament\Resources\Pickups\PickupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPickup extends EditRecord
{
    protected static string $resource = PickupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
