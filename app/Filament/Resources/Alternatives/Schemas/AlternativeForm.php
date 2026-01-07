<?php

namespace App\Filament\Resources\Alternatives\Schemas;

use App\Models\Criteria;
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
                        TextInput::make('name')
                            ->autocomplete('off')
                            ->placeholder('Enter alternative name')
                            ->required(),
                        Textarea::make('address')
                            ->placeholder('Enter alternative address')
                            ->rows(3)
                            ->extraInputAttributes(['style' => 'resize: none;'])
                            ->columnSpanFull(),
                    ]),

                Section::make('Criteria')
                    ->icon(Heroicon::OutlinedRectangleStack)
                    ->columns(3)
                    ->schema(function() {
                        return Criteria::all()->map(function($criteria) {
                            return TextInput::make("criteria_values.{$criteria->id}")
                                ->label($criteria->title . ' - ' . $criteria->description)
                                ->placeholder("Enter value for {$criteria->title}")
                                ->autocomplete('off')
                                ->required();
                        })->toArray();
                    })
            ]);
    }
}
