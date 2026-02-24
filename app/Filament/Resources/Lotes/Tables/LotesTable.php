<?php

namespace App\Filament\Resources\Lotes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class LotesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('manzana.proyecto.nombre')
                    ->label('Proyecto')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('manzana.nombre')
                    ->label('Manzana')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('nombre')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('superficie')
                    ->suffix(' m²')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('precio')
                    ->money('USD')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('loteEstado.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($record): string => $record->loteEstado?->color ?? 'gray'),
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
