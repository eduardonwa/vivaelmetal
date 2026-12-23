<?php

namespace App\Filament\Resources\GuestbookEntries\Tables;

use App\Filament\Resources\GuestbookEntries\GuestbookEntryResource;
use App\Models\GuestbookEntry;
use Filament\Actions\ViewAction;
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
                    ->limit(80),
                TextColumn::make('website')
                    ->limit(40),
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
            ->recordUrl(fn (GuestbookEntry $record): string => GuestbookEntryResource::getUrl('view', ['record' => $record]))
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
