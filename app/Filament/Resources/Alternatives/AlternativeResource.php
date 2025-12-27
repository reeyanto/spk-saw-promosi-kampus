<?php

namespace App\Filament\Resources\Alternatives;

use App\Filament\Resources\Alternatives\Pages\CreateAlternative;
use App\Filament\Resources\Alternatives\Pages\EditAlternative;
use App\Filament\Resources\Alternatives\Pages\ListAlternatives;
use App\Filament\Resources\Alternatives\Schemas\AlternativeForm;
use App\Filament\Resources\Alternatives\Tables\AlternativesTable;
use App\Models\Alternative;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AlternativeResource extends Resource
{
    protected static ?string $model = Alternative::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::AcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Data';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AlternativeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AlternativesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAlternatives::route('/'),
            'create' => CreateAlternative::route('/create'),
            'edit' => EditAlternative::route('/{record}/edit'),
        ];
    }
}
