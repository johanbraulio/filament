<?php

namespace App\Filament\Pages;

use App\Models\Lote;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ReporteLotes extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected string $view = 'filament.pages.reporte-lotes';

    protected static ?string $title = 'Reporte de Lotes';

    public function table(Table $table): Table
    {
        return $table
            ->query(Lote::query())
            ->columns([
                TextColumn::make('manzana.proyecto.nombre')
                    ->label('Proyecto')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('manzana.nombre')
                    ->label('Manzana')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('nombre')
                    ->label('Lote')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('loteEstado.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($record): string => $record->loteEstado?->color ?? 'gray'),
                TextColumn::make('precio')
                    ->money('USD')
                    ->label('Precio Total'),
                TextColumn::make('ventas_sum_monto_pagado')
                    ->label('Total Pagado')
                    ->sum('ventas', 'monto_pagado')
                    ->money('USD'),
            ])
            ->filters([
                SelectFilter::make('proyecto')
                    ->relationship('manzana.proyecto', 'nombre')
                    ->label('Proyecto'),
                SelectFilter::make('manzana')
                    ->relationship('manzana', 'nombre')
                    ->label('Manzana'),
            ])
            ->actions([
                Action::make('detalle')
                    ->label('Detalle de Pagos')
                    ->icon('heroicon-o-eye')
                    ->modalContent(fn ($record) => view('filament.components.lote-detalle-modal', ['lote' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Cerrar'),
            ]);
    }
}
