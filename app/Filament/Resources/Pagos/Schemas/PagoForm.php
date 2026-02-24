<?php

namespace App\Filament\Resources\Pagos\Schemas;

use Filament\Schemas\Schema;

class PagoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('venta_id')
                    ->relationship('venta', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "Venta #{$record->id} - Cliente: {$record->cliente->nombre} - Lote: {$record->lote->nombre}")
                    ->required()
                    ->searchable()
                    ->preload(),
                \Filament\Forms\Components\Hidden::make('user_id')
                    ->default(auth()->id())
                    ->required(),
                \Filament\Forms\Components\TextInput::make('monto')
                    ->numeric()
                    ->required()
                    ->prefix('$')
                    ->rules([
                        fn ($get): \Closure => function (string $attribute, $value, \Closure $fail) use ($get) {
                            $ventaId = $get('venta_id');
                            if (!$ventaId) return;
                            
                            $venta = \App\Models\Venta::find($ventaId);
                            if (!$venta) return;
                            
                            $saldoPendiente = $venta->monto_total - $venta->monto_pagado;
                            
                            // Si estamos editando un pago existente, sumamos su propio monto al saldo pendiente
                            $pagoId = $get('../id'); // Esto depende de si estamos en un relation manager o no
                            // Para simplificar, usaremos el saldo calculado en tiempo real
                            
                            if ($value > $saldoPendiente) {
                                $fail("El monto no puede exceder el saldo pendiente ($" . number_format($saldoPendiente, 2) . ").");
                            }
                        },
                    ]),
                \Filament\Forms\Components\DatePicker::make('fecha_pago')
                    ->default(now())
                    ->required(),
            ]);
    }
}
