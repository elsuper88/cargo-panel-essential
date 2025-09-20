<?php

namespace App\Filament\Resources\Items\Pages;

use App\Filament\Resources\Items\ItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Jenssegers\Agent\Agent;

class ListItems extends ListRecords
{
    protected static string $resource = ItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->icon('heroicon-o-plus')
                ->createAnother(false)
                ->slideOver(fn() => self::getDivice())
                ->stickyModalHeader()
                ->modalAutofocus(false)
                ->stickyModalFooter(),
        ];
    }

    protected static function getDivice(): bool
    {
        $agent = new Agent();
        $isMobile = $agent->isMobile();

        return $isMobile;
    }
}
