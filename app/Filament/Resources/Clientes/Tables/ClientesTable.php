<?php

namespace App\Filament\Resources\Clientes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class ClientesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('nombre')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('apellido_paterno')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('apellido_materno')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('documento')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('telefono')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
