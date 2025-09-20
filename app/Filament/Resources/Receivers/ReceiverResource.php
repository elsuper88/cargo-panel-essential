<?php

namespace App\Filament\Resources\Receivers;

use App\Filament\Resources\Receivers\Pages\CreateReceiver;
use App\Filament\Resources\Receivers\Pages\EditReceiver;
use App\Filament\Resources\Receivers\Pages\ListReceivers;
use App\Filament\Resources\Receivers\Pages\ViewReceiver;
use App\Filament\Resources\Receivers\Pages\ManageAddresses;
use App\Filament\Resources\Receivers\Pages\ManagePhones;
use App\Filament\Resources\Receivers\Schemas\ReceiverForm;
use App\Filament\Resources\Receivers\Schemas\ReceiverInfolist;
use App\Filament\Resources\Receivers\Tables\ReceiversTable;
use App\Models\Receiver;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Pages\Page;

class ReceiverResource extends Resource
{
    protected static ?string $model = Receiver::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Clientes';

    protected static ?string $navigationLabel = 'Receptores';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'fname';

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Start;

    public static function form(Schema $schema): Schema
    {
        return ReceiverForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ReceiverInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReceiversTable::configure($table);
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
            'index' => ListReceivers::route('/'),
            'create' => CreateReceiver::route('/create'),
            'view' => ViewReceiver::route('/{record}'),
            'edit' => EditReceiver::route('/{record}/edit'),
            'addresses' => Pages\ManageAddresses::route('/{record}/addresses'),
            'phones' => Pages\ManagePhones::route('/{record}/phones'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Receptor';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Receptores';
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['lname', 'fname'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Nombre' => $record->fname." ".$record->lname,
        ];
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            Pages\ViewReceiver::class,
            Pages\EditReceiver::class,
            Pages\ManageAddresses::class,
            Pages\ManagePhones::class,
        ]);
    }
}
