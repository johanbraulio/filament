<?php

namespace App\Filament\Resources\Manzanas;

use App\Filament\Resources\Manzanas\Pages\CreateManzana;
use App\Filament\Resources\Manzanas\Pages\EditManzana;
use App\Filament\Resources\Manzanas\Pages\ListManzanas;
use App\Filament\Resources\Manzanas\Schemas\ManzanaForm;
use App\Filament\Resources\Manzanas\Tables\ManzanasTable;
use App\Models\Manzana;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ManzanaResource extends Resource
{
    protected static ?string $model = Manzana::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Configuración';

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return ManzanaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ManzanasTable::configure($table);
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
            'index' => ListManzanas::route('/'),
            'create' => CreateManzana::route('/create'),
            'edit' => EditManzana::route('/{record}/edit'),
        ];
    }
}
