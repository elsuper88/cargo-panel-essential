<?php

namespace App\Filament\Resources\Senders\Schemas;

use Filament\Schemas\Schema;
use RalphJSmit\Filament\Activitylog\Filament\Infolists\Components\Timeline;
use Filament\Schemas\Components\Section;
use App\Models\ActivityLogExpanded;
use Spatie\Activitylog\Models\Activity;
use App\Models\Sender;
use Filament\Actions\Action;
//weight
use App\Models\SenderAddress;



class SenderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                Timeline::make()
                    ->hiddenLabel()
                    ->searchable()
                    ->emptyStateHeading('Sin registro de actividades')
                    ->emptyStateDescription('No hay actividades registradas para este remitente.')
                    ->emptyStateIcon('tabler-history-off')
                    ->withRelations(['addresses'])
                    // ->itemBadges([
                    //     'updated' => 'Actualizado',
                    // ])
                    // ->itemBadgeColors([
                    //     'updated' => 'info',
                    // ])
                    // ->itemActions('updated', [
                    //     Action::make('view_url_in_search_console')
                    //       ->label('Open')
                    //       ->link()
                    //       ->icon('heroicon-m-magnifying-glass')
                    //       ->url(fn (Sender $sender) => "https://search.google.com/....")
                    //       ->color('info')
                    //       ->size('sm'),
                    // ])
                    ->itemIcons([
                        'created' => 'tabler-user-plus',
                        'updated' => function (Activity $activity) {
                            if ($activity->batch_uuid) {
                                return Activity::where('batch_uuid', $activity->batch_uuid)->max('id') == $activity->id ? 'heroicon-o-pencil' : '';
                            } else {
                                return '';
                            }
                        },  
                        'deleted' => 'tabler-user-minus',
                        'restored' => 'tabler-user-check',
                        '*', 'heroicon-o-home-modern', [SenderAddress::class],
                    ])
                    ->itemIconColors([
                        'created' => 'success',
                        'updated' => function (Activity $activity) {
                            if ($activity->batch_uuid) {
                                return Activity::where('batch_uuid', $activity->batch_uuid)->max('id') == $activity->id ? 'info' : 'gray';
                            } else {
                                return 'gray';
                            }
                        },
                        'deleted' => 'danger',
                        'restored' => 'info',
                        '*', 'warning', [SenderAddress::class],

                    ])
                    ->getRecordTitleUsing(SenderAddress::class, fn (SenderAddress $address) => "#" . str_pad($address->id, 4, '0', STR_PAD_LEFT))
                    ->attributeLabels([
                        'document_number' => 'El número de identificación',
                        'document_type' => 'El tipo de identificación',
                        'lname' => 'El apellido',
                        'fname' => 'El nombre',
                        'email' => 'El correo electrónico',
                        'newsletter' => 'Si desea recibir notificaciones',
                        'notes' => 'Las nota',
                        'is_primary' => 'Si es la dirección principal',
                    ])
      
                    ->attributeValues([
                        'newsletter' => fn ($value) => $value ? 'Si' : 'No',
                        'document_type' => function ($value) {
                            return $value === 'cedula' ? 'Cédula' : ($value === 'pasaporte' ? 'Pasaporte' : 'Social Security Number (SSN)');
                        },
                        'is_primary' => fn (?bool $value) => $value ? 'Si' : 'No',
                    ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

}
