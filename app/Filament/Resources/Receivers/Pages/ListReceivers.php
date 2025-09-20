<?php

namespace App\Filament\Resources\Receivers\Pages;

use App\Filament\Resources\Receivers\ReceiverResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Forms\Components\Select;
use App\Models\Sender;
use Filament\Actions\Action;

class ListReceivers extends ListRecords
{
    protected static string $resource = ReceiverResource::class;

    protected function getHeaderActions(): array
    {
        return [
           Action::make('agregar-receptor')
                ->label('Crear receptor')
                ->icon('heroicon-o-plus')
                ->color('primary')
                ->modalWidth('sm')
                ->modalHeading('Seleccione el remitente')
                ->modalSubmitActionLabel('Crear receptor')
                ->modalIcon('tabler-users-plus')
                ->modalIconColor('primary')
                ->schema([
                    Select::make('sender_id')
                        ->searchDebounce(200)
                        ->label('Remitentes')
                        ->relationship('sender', 'fname')
                        ->getOptionLabelFromRecordUsing(fn (Sender $record): string => "{$record->fname} {$record->lname}")
                        ->searchable()
                        ->preload(),
                ])
                ->modalSubmitAction(fn (Action $action) => $action
                ->icon('heroicon-s-plus')
                ->color('primary')
                )
                ->action(function ($data) {
                    if ($data['sender_id']) {
                        return redirect('receivers/create/?sender=' . $data['sender_id']);
                    }
                })
                ->requiresConfirmation(false)
                ->visible(fn () => true)
                ->recordTitleAttribute('full_name'),
        ];
    }
}
