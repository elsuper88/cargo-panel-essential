<?php

namespace App\Filament\Resources\Receivers\Pages;

use App\Filament\Resources\Receivers\ReceiverResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use BackedEnum;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Filament\Actions\Action;
use Illuminate\Support\Str;
use App\Models\Sender;


class EditReceiver extends EditRecord
{
    protected static string $resource = ReceiverResource::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    public static function getNavigationLabel(): string
    {
        return 'Información básica';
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
            Receptor <span style="font-size: 25px;font-weight: 400;color: #a9a9a9;"> | $receivername</span>
        </span>
        HTML);
    }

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
            ""                                  => $receiver->full_name,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            //ViewAction::make(),
            DeleteAction::make()
              ->icon('heroicon-o-trash'),
        ];
    }

    // Customize redirect after save
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    // Customize frontendnotification after save
    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->icon('heroicon-o-check-circle')
            ->title('Receptor actualizado')
            ->body('El receptor ha sido actualizado satisfactoriamente.');
    }

    protected function afterSave(): void
    {
       //Db notification after save
       $user = Auth::user();

       Notification::make()
            ->success()
            ->icon('heroicon-o-check-circle')
            ->title("{$user->name} actualizó el receptor.")
            ->body('El receptor' . Str::markdown('**' . str_pad(intval($this->getRecord()->id), 4, '0', STR_PAD_LEFT) . '**') .' ha sido actualizado satisfactoriamente.')
            ->actions([
                Action::make('view')
                    ->button()
                    ->label('Ver receptor')
                    ->icon('heroicon-o-eye')
                    ->link()
                    ->url($this->getResource()::getUrl('edit', ['record' => $this->getRecord()]), shouldOpenInNewTab: true),
            ])
            ->sendToDatabase(User::all());
    }
}
