<?php

namespace App\Filament\Resources\Ventas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class VentasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('cliente.nombre')
                    ->label('Cliente')
                    ->formatStateUsing(fn ($record) => "{$record->cliente->nombre} {$record->cliente->apellido_paterno}")
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('lote.nombre')
                    ->label('Lote')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('monto_total')
                    ->money('USD')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('monto_pagado')
                    ->money('USD')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pendiente' => 'warning',
                        'completado' => 'success',
                    }),
                \Filament\Tables\Columns\TextColumn::make('user.name')
                    ->label('Vendedor')
                    ->sortable(),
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
