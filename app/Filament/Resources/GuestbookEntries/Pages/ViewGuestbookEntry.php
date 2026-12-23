<?php

namespace App\Filament\Resources\GuestbookEntries\Pages;

use App\Filament\Resources\GuestbookEntries\GuestbookEntryResource;
use App\Models\GuestbookEntry;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;

class ViewGuestbookEntry extends ViewRecord
{
    protected static string $resource = GuestbookEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->color('success')
                ->authorize('update')
                ->visible(fn (GuestbookEntry $record): bool => ! $record->is_private && ! $record->is_approved)
                ->requiresConfirmation()
                ->action(function (GuestbookEntry $record): void {
                    $record->is_approved = true;
                    $record->save();
                }),
            Action::make('unpublish')
                ->authorize('update')
                ->visible(fn (GuestbookEntry $record): bool => ! $record->is_private && $record->is_approved)
                ->requiresConfirmation()
                ->action(function (GuestbookEntry $record): void {
                    $record->is_approved = false;
                    $record->save();
                }),
            DeleteAction::make()
                ->label(fn (GuestbookEntry $record): string => ! $record->is_private && ! $record->is_approved ? 'Reject and delete' : 'Delete')
                ->successRedirectUrl(GuestbookEntryResource::getUrl('index')),
        ];
    }
}
