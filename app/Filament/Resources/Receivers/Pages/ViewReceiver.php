<?php

namespace App\Filament\Resources\Receivers\Pages;

use App\Filament\Resources\Receivers\ReceiverResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use BackedEnum;
use App\Models\Sender;

class ViewReceiver extends ViewRecord
{
    protected static string $resource = ReceiverResource::class;

    protected static ?string $navigationLabel = 'Historial de cambios';
    protected static string | BackedEnum | null $navigationIcon = 'tabler-history';
    protected static ?int $navigationSort = 4;


    public function getBreadcrumbs(): array
    {
        $receiver = $this->getRecord();
        $senderId = $receiver->sender_id;
        $sender = Sender::find($senderId);
        $idFormatted = "";

        $senderName = sprintf(
            '%s %s %s',
            $idFormatted,
            $sender->fname,
            $sender->lname,
        );

        return [
            '/senders'                          => 'Remitentes',
            "/senders/{$sender->id}/edit"       => $senderName,
            "/senders/{$sender->id}/receivers"  => "Receptores",
            "/receivers/{$receiver->id}/edit"   => $receiver->full_name,
            ""                                  => "Historial de cambios",
        ];
    }

    public function getTitle(): HtmlString
    {


    $receiver = $this->getRecord();
    $idformated = str_pad(intval($receiver->id), 4, '0', STR_PAD_LEFT);

    $receivername = sprintf(
        '#%s %s %s',
        $idformated,
        $receiver->fname,
        $receiver->lname,
    );

    return new HtmlString(<<<HTML
        <span>
            Historial de cambios <span style="font-size: 25px;font-weight: 400;color: #a9a9a9;"> | $receivername</span>
        </span>
        HTML);
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->label('Editar receptor')
                ->icon('heroicon-s-pencil'),
        ];
    }
}
