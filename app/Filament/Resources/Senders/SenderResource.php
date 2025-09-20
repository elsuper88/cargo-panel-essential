<?php

namespace App\Filament\Resources\Senders;

use App\Filament\Resources\Senders\Pages\CreateSender;
use App\Filament\Resources\Senders\Pages\EditSender;
use App\Filament\Resources\Senders\Pages\ListSenders;
use App\Filament\Resources\Senders\Pages\ViewSender;
use App\Filament\Resources\Senders\Pages\ManageAddresses;
use App\Filament\Resources\Senders\Pages\ManagePhones;
use App\Filament\Resources\Senders\Pages\ManageReceivers;
use App\Filament\Resources\Senders\Schemas\SenderForm;
use App\Filament\Resources\Senders\Schemas\SenderInfolist;
use App\Filament\Resources\Senders\Tables\SendersTable;
use App\Models\Sender;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Pages\Page;

class SenderResource extends Resource
{
    protected static ?string $model = Sender::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static string|UnitEnum|null $navigationGroup = 'Clientes';

    protected static ?string $navigationLabel = 'Remitentes';

    protected static ?int $navigationSort = 1;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Start;

    public static function form(Schema $schema): Schema
    {
        return SenderForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SenderInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SendersTable::configure($table);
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
            'index' => ListSenders::route('/'),
            'create' => CreateSender::route('/create'),
            'view' => ViewSender::route('/{record}'),
            'edit' => EditSender::route('/{record}/edit'),
            'addresses' => Pages\ManageAddresses::route('/{record}/addresses'),
            'phones' => Pages\ManagePhones::route('/{record}/phones'),
            'receivers' => Pages\ManageReceivers::route('/{record}/receivers'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Remitente';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Remitentes';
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
        $items = $page->generateNavigationItems([
            Pages\ViewSender::class,
            Pages\EditSender::class,
            Pages\ManageAddresses::class,
            Pages\ManagePhones::class,
            Pages\ManageReceivers::class,
        ]);

        // Agregar badge al item de ManageReceivers
        foreach ($items as $item) {
            if ($item->getUrl() === Pages\ManageReceivers::getUrl(['record' => $page->getRecord()])) {
                $receiversCount = $page->getRecord()->receivers()->count();
                if ($receiversCount > 0) {
                    $item->badge($receiversCount);
                }
                break;
            }
        }

        return $items;
    }
}
