<?php

namespace App\Filament\Resources\GuestbookEntries\Schemas;

use App\Models\GuestbookEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class GuestbookEntryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('status')
                    ->state(fn (GuestbookEntry $record): string => match (true) {
                        $record->is_private => 'Private',
                        $record->is_approved => 'Approved',
                        default => 'Pending',
                    }),
                TextEntry::make('website')
                    ->placeholder('—'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('message')
                    ->extraAttributes(['style' => 'white-space: pre-wrap; overflow-wrap: anywhere;'])
                    ->columnSpanFull(),
            ]);
    }
}
