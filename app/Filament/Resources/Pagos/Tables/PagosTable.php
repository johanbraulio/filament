<?php

namespace App\Filament\Resources\Pagos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class PagosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('venta.id')
                    ->label('Venta #')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('venta.cliente.nombre')
                    ->label('Cliente')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('monto')
                    ->money('USD')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('fecha_pago')
                    ->date()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('user.name')
                    ->label('Registrado por')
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
