<?php

namespace App\Filament\Resources\Pickups;

use App\Filament\Resources\Pickups\Pages\CreatePickup;
use App\Filament\Resources\Pickups\Pages\EditPickup;
use App\Filament\Resources\Pickups\Pages\ListPickups;
use App\Filament\Resources\Pickups\Schemas\PickupForm;
use App\Filament\Resources\Pickups\Tables\PickupsTable;
use App\Models\Pickup;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PickupResource extends Resource
{
    protected static ?string $model = Pickup::class;

    protected static string|BackedEnum|null $navigationIcon = 'tabler-truck-delivery';

    protected static string|UnitEnum|null $navigationGroup = 'Gestión de Recogidas';

    protected static ?string $navigationLabel = 'Recogidas';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return PickupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PickupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPickups::route('/'),
            //'create' => CreatePickup::route('/create'),
            //'edit' => EditPickup::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'recogida';
    }
    
    public static function getPluralModelLabel(): string
    {
        return 'recogidas';
    }
}
