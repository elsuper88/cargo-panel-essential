<?php

namespace App\Filament\Resources\Senders\Pages;

use App\Filament\Resources\Senders\SenderResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ViewSender extends ViewRecord
{
    protected static string $resource = SenderResource::class;

    public function getBreadcrumbs(): array
    {
        $sender = $this->getRecord();
        $idFormatted = "";

        $senderName = sprintf(
            '%s %s %s',
            $idFormatted,
            $sender->fname,
            $sender->lname,
        );

        return [
            '/senders'  => 'Remitentes',
            ""          => $senderName,
        ];
    }

    public function getTitle(): HtmlString
    {
        $sender = $this->getRecord();
        $idFormatted = str_pad(intval($sender->id), 4, '0', STR_PAD_LEFT);

        $senderName = sprintf(
            '#%s %s %s',
            $idFormatted,
            $sender->fname,
            $sender->lname,
        );

        return new HtmlString(<<<HTML
            <span class="fi-header">
                Cliente <span style="font-size: 25px;font-weight: 200;color: #a9a9a9;"> | $senderName</span>
            </span>
            HTML);
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
