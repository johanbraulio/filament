<?php

namespace App\Filament\Resources\Clientes\Schemas;

use Filament\Schemas\Schema;

class ClienteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('nombre')
                    ->required()
                    ->maxLength(255),
                \Filament\Forms\Components\TextInput::make('apellido_paterno')
                    ->required()
                    ->maxLength(255),
                \Filament\Forms\Components\TextInput::make('apellido_materno')
                    ->maxLength(255),
                \Filament\Forms\Components\TextInput::make('documento')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(20),
                \Filament\Forms\Components\TextInput::make('telefono')
                    ->tel()
                    ->maxLength(20),
                \Filament\Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255),
            ]);
    }
}
