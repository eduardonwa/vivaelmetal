<?php

namespace App\Filament\Resources\GuestbookEntries;

use App\Filament\Resources\GuestbookEntries\Pages\ListGuestbookEntries;
use App\Filament\Resources\GuestbookEntries\Pages\ViewGuestbookEntry;
use App\Filament\Resources\GuestbookEntries\Schemas\GuestbookEntryInfolist;
use App\Filament\Resources\GuestbookEntries\Tables\GuestbookEntriesTable;
use App\Models\GuestbookEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class GuestbookEntryResource extends Resource
{
    protected static ?string $model = GuestbookEntry::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function infolist(Schema $schema): Schema
    {
        return GuestbookEntryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GuestbookEntriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGuestbookEntries::route('/'),
            'view' => ViewGuestbookEntry::route('/{record}'),
        ];
    }
}
