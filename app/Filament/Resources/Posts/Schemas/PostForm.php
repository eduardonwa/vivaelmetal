<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DateTimePicker::make('published_at'),

                Tabs::make('Language')
                    ->tabs([
                        Tab::make('Español')
                            ->columns(2)
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(
                                        fn (Set $set, ?string $state) =>
                                            $set('slug', Str::slug($state ?? ''))
                                    ),

                                TextInput::make('slug')
                                    ->required()
                                    ->unique(ignoreRecord: true),

                                MarkdownEditor::make('content')
                                    ->required()
                                    ->columnSpanFull()
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsDirectory('posts'),
                            ]),

                        Tab::make('English')
                            ->columns(2)
                            ->schema([
                                TextInput::make('title_en')
                                    ->label('Title')
                                    ->maxLength(255)
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(function (Set $set, ?string $state): void {
                                        $slug = Str::slug($state ?? '');

                                        $set('slug_en', $slug === '' ? null : $slug);
                                    }),

                                TextInput::make('slug_en')
                                    ->label('Slug')
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? $state : null),

                                MarkdownEditor::make('content_en')
                                    ->label('Content')
                                    ->columnSpanFull()
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsDirectory('posts'),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
