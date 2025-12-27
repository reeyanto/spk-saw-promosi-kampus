<?php

namespace App\Filament\Resources\Alternatives\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AlternativeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Alternative')
                    ->icon(Heroicon::AcademicCap)
                    ->schema([
                        TextInput::make('title')
                            ->autocomplete('off')
                            ->placeholder('Enter alternative title')
                            ->required(),
                        Textarea::make('description')
                            ->placeholder('Enter alternative description')
                            ->rows(3)
                            ->extraInputAttributes(['style' => 'resize: none;'])
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
