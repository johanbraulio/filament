<?php

namespace App\Filament\Resources\Ventas\Schemas;

use Filament\Schemas\Schema;

class VentaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('cliente_id')
                    ->relationship('cliente', 'nombre')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido_paterno} {$record->apellido_materno}")
                    ->required()
                    ->searchable()
                    ->preload(),
                \Filament\Forms\Components\Select::make('lote_id')
                    ->relationship('lote', 'nombre', function ($query) {
                        return $query->whereHas('loteEstado', function ($q) {
                            $q->where('nombre', 'Disponible');
                        });
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, $set) {
                        if ($state) {
                            $lote = \App\Models\Lote::find($state);
                            $set('monto_total', $lote?->precio);
                        }
                    }),
                \Filament\Forms\Components\Hidden::make('user_id')
                    ->default(auth()->id())
                    ->required(),
                \Filament\Forms\Components\TextInput::make('monto_total')
                    ->numeric()
                    ->required()
                    ->prefix('$')
                    ->dehydrated(),
                \Filament\Forms\Components\TextInput::make('monto_pagado')
                    ->numeric()
                    ->default(0)
                    ->disabled()
                    ->dehydrated()
                    ->prefix('$'),
                \Filament\Forms\Components\Select::make('estado')
                    ->options([
                        'pendiente' => 'Pendiente (Apartado)',
                        'completado' => 'Completado (Vendido)',
                    ])
                    ->default('pendiente')
                    ->required(),
            ]);
    }
}
