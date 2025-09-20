<?php

namespace App\Filament\Resources\ItemCategories\Pages;

use App\Filament\Resources\ItemCategories\ItemCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\StaticAction;
use Illuminate\Support\HtmlString;

class ListItemCategory extends ListRecords
{
    protected static string $resource = ItemCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->createAnother(false)
                ->modalWidth('sm')
                ->icon('heroicon-o-plus')
                ->modalSubmitAction(function ($action) {
                    return $action
                        ->label('Guardar categoria')
                        ->icon('gmdi-save-o');
                }),
        ];
    }
}
