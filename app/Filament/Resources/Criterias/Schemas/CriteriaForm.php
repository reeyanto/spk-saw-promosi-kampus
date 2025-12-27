<?php

namespace App\Filament\Resources\Criterias\Schemas;

use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class CriteriaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Criteria')
                    ->icon(Heroicon::OutlinedRectangleStack)
                    ->columnSpanFull()
                    ->columns(2)
                    ->components([
                        TextInput::make('title')
                            ->autocomplete(false)
                            ->placeholder('Enter criteria title')
                            ->columnSpanFull()
                            ->required(),
                        Textarea::make('description')
                            ->rows(3)
                            ->placeholder('Enter criteria description')
                            ->extraInputAttributes(['style' => 'resize: none;'])
                            ->columnSpanFull(),
                        TextInput::make('weight')
                            ->placeholder('Enter criteria weight')
                            ->required()
                            ->numeric(),
                        Select::make('type')
                            ->placeholder('Select criteria type')
                            ->options([
                                'benefit' => 'Benefit',
                                'cost' => 'Cost',
                            ])
                        ->required()
                    ]),
            ]);
    }
}
