<?php

namespace App\Filament\Resources\Manzanas\Schemas;

use Filament\Schemas\Schema;

class ManzanaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('proyecto_id')
                    ->relationship('proyecto', 'nombre')
                    ->required()
                    ->searchable()
                    ->preload(),
                \Filament\Forms\Components\TextInput::make('nombre')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
