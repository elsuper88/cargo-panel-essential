<?php

namespace App\Filament\Resources\Pickups\Pages;

use App\Filament\Resources\Pickups\PickupResource;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Filament\Actions\StaticAction;
use Jenssegers\Agent\Agent;
use App\Models\Sender;


class ListPickups extends ListRecords
{
    protected static string $resource = PickupResource::class;

    protected function getHeaderActions(): array
    {
        $agent = new Agent();
        $isMobile = $agent->isMobile();

        return [
            CreateAction::make('crear')
                ->createAnother(false)
                ->modalWidth('max-w-5xl')
                ->slideOver(fn() => self::getDivice())
                ->modalSubmitAction(function ($action){
                       return $action
                                  ->label('Guardar recogida')
                                  ->icon('heroicon-o-truck');
                })
                ->modalHeading(function ($arguments) {
                    $senderName = Sender::find($arguments['sender'])->full_name;

                    return new HtmlString(<<<HTML
                        <span class="fi-header">
                            Crear recogida 
                            <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | Para
                            {$senderName}
                            </span>
                        </span>
                    HTML);
                })
                ->extraAttributes([ 'style' => 'display:none' ])
                ->beforeFormFilled(function ($data, $arguments){
                    $data['sender_id'] = $arguments['sender'];
                    return $data;
                }),

            Action::make('agregarruta')
                ->label('Crear recogida')
                ->icon('heroicon-o-plus')
                ->modalWidth('sm')
                ->modalSubmitActionLabel('Crear')
                ->form([
                    Select::make('sender_id')
                        ->label('Seleccione un remitente')
                        ->relationship(name: 'sender', titleAttribute: 'fname')
                        ->searchable(['fname', 'lname'])
                        ->searchDebounce(200)
                        ->getOptionLabelFromRecordUsing(fn (Model $record) => "{$record->full_name} ")
                        ->preload()
                        ->required(),
                ])
                ->action(function (array $data) {
                    $arguments = [
                        'sender' => $data['sender_id'],
                    ];

                    $this->replaceMountedAction('crear', $arguments);
                }),
        ];
    }

    protected static function getDivice(): bool
    {
        $agent = new Agent();
        $isMobile = $agent->isMobile();
        return $isMobile;
    }

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getTableQuery()
            ->with(['sender', 'receiver', 'senderPhone', 'senderAddress', 'status', 'user']);
    }
}
