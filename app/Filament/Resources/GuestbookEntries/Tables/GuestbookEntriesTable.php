<?php

namespace App\Filament\Resources\GuestbookEntries\Tables;

use App\Models\GuestbookEntry;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GuestbookEntriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('message')
                    ->wrap(),
                TextColumn::make('website')
                    ->wrap(),
                TextColumn::make('status')
                    ->state(fn (GuestbookEntry $record): string => match (true) {
                        $record->is_private => 'Private',
                        $record->is_approved => 'Approved',
                        default => 'Pending',
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                Action::make('approve')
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
                    ->action(function (GuestbookEntry $record): void {
                        $record->is_approved = false;
                        $record->save();
                    }),
                DeleteAction::make(),
            ]);
    }
}
