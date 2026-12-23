<?php

namespace App\Filament\Resources\GuestbookEntries\Tables;

use App\Filament\Resources\GuestbookEntries\Schemas\GuestbookEntryInfolist;
use App\Models\GuestbookEntry;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;
use Filament\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;

class GuestbookEntriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('message')
                    ->limit(80),
                TextColumn::make('status')
                    ->state(fn (GuestbookEntry $record): string => match (true) {
                        $record->is_private => 'Private',
                        $record->is_approved => 'Approved',
                        default => 'Pending',
                    })
                    ->sortable(['is_private', 'is_approved']),
                TextColumn::make('created_at')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->recordUrl(null)
            ->recordAction('view')
            ->recordActions([
                ViewAction::make()
                    ->schema(fn (Schema $schema): Schema => GuestbookEntryInfolist::configure($schema))
                    ->modalWidth(Width::TwoExtraLarge)
                    ->authorize('view')
                    ->extraModalFooterActions(fn (?GuestbookEntry $record): array => $record === null ? [] : self::moderationActions($record)),
            ])
            ->toolbarActions([
                BulkAction::make('approve')
                    ->label('Approve selected')
                    ->color('success')
                    ->requiresConfirmation()
                    ->authorizeIndividualRecords('update')
                    ->action(function (Collection $records): void {
                        foreach ($records as $record) {
                            if ($record->is_private || $record->is_approved) {
                                continue;
                            }

                            $record->is_approved = true;
                            $record->save();
                        }
                    })
                    ->deselectRecordsAfterCompletion()
                    ->successNotificationTitle('Messages approved')
            ])
            ->checkIfRecordIsSelectableUsing(
                fn (GuestbookEntry $record): bool =>
                    ! $record->is_private && ! $record->is_approved
            );
    }

    /**
     * @return array<int, Action>
     */
    private static function moderationActions(GuestbookEntry $entry): array
    {
        return [
            Action::make('approve')
                ->record($entry)
                ->color('success')
                ->authorize('update')
                ->visible(fn (GuestbookEntry $record): bool => ! $record->is_private && ! $record->is_approved)
                ->requiresConfirmation()
                ->action(function (GuestbookEntry $record): void {
                    Gate::authorize('update', $record);

                    $record->is_approved = true;
                    $record->save();
                })
                ->cancelParentActions(),
            Action::make('unpublish')
                ->record($entry)
                ->authorize('update')
                ->visible(fn (GuestbookEntry $record): bool => ! $record->is_private && $record->is_approved)
                ->requiresConfirmation()
                ->action(function (GuestbookEntry $record): void {
                    Gate::authorize('update', $record);

                    $record->is_approved = false;
                    $record->save();
                })
                ->cancelParentActions(),
            DeleteAction::make()
                ->record($entry)
                ->authorize('delete')
                ->label(fn (GuestbookEntry $record): string => ! $record->is_private && ! $record->is_approved ? 'Reject and delete' : 'Delete')
                ->cancelParentActions(),
        ];
    }
}
