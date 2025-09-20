<?php

namespace App\Filament\Resources\Senders\Pages;

use App\Filament\Resources\Senders\SenderResource;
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


class EditSender extends EditRecord
{
    protected static string $resource = SenderResource::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    public static function getNavigationLabel(): string
    {
        return 'Información básica';
    }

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
            ->title('Remitente actualizado')
            ->body('El remitente ha sido actualizado satisfactoriamente.');
    }

    protected function afterSave(): void
    {
       //Db notification after save
       $user = Auth::user();

       Notification::make()
            ->success()
            ->icon('heroicon-o-check-circle')
            ->title("{$user->name} actualizó el remitente.")
            ->body('El remitente' . Str::markdown('**' . str_pad(intval($this->getRecord()->id), 4, '0', STR_PAD_LEFT) . '**') .' ha sido actualizado satisfactoriamente.')
            ->actions([
                Action::make('view')
                    ->button()
                    ->label('Ver remitente')
                    ->icon('heroicon-o-eye')
                    ->link()
                    ->url($this->getResource()::getUrl('edit', ['record' => $this->getRecord()]), shouldOpenInNewTab: true),
            ])
            ->sendToDatabase(User::all());
    }
}
