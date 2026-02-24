<?php

namespace App\Filament\Resources\Lotes\Schemas;

use Filament\Schemas\Schema;

class LoteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('manzana_id')
                    ->relationship('manzana', 'nombre')
                    ->required()
                    ->searchable()
                    ->preload(),
                \Filament\Forms\Components\TextInput::make('nombre')
                    ->required()
                    ->maxLength(255),
                \Filament\Forms\Components\Textarea::make('descripcion')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                \Filament\Forms\Components\TextInput::make('superficie')
                    ->numeric()
                    ->required()
                    ->suffix('m²'),
                \Filament\Forms\Components\TextInput::make('precio')
                    ->numeric()
                    ->required()
                    ->prefix('$'),
                \Filament\Forms\Components\Select::make('lote_estado_id')
                    ->relationship('loteEstado', 'nombre')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->rules([
                        fn ($get, $record): \Closure => function (string $attribute, $value, \Closure $fail) use ($get, $record) {
                            $estadoEscriturado = \App\Models\LoteEstado::where('nombre', 'Escriturado')->first();
                            if ($value == $estadoEscriturado?->id) {
                                $lote = $record;
                                // Si es nuevo lote, no puede ser escriturado de entrada
                                if (!$lote) {
                                    $fail("Un nuevo lote no puede iniciar con estado Escriturado.");
                                    return;
                                }
                                
                                $venta = $lote->ventas()->where('estado', 'completado')->latest()->first();
                                if (!$venta || ($venta->monto_pagado < $venta->monto_total)) {
                                    $fail("El lote debe estar totalmente pagado antes de ser Escriturado.");
                                }
                            }
                        },
                    ]),
            ]);
    }
}
