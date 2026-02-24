<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Estados de Lote
        $estadoDisponible = \App\Models\LoteEstado::firstOrCreate(['nombre' => 'Disponible'], ['color' => 'success']);
        \App\Models\LoteEstado::firstOrCreate(['nombre' => 'Apartado'], ['color' => 'warning']);
        \App\Models\LoteEstado::firstOrCreate(['nombre' => 'Vendido'], ['color' => 'danger']);
        \App\Models\LoteEstado::firstOrCreate(['nombre' => 'Escriturado'], ['color' => 'info']);

        // 2. Usuarios
        $user = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'admin',
                'password' => \Illuminate\Support\Facades\Hash::make('admin'),
            ]
        );

        // 3. Clientes
        $clientes = \App\Models\Cliente::factory(10)->create();

        // 4. Proyectos, Manzanas y Lotes
        \App\Models\Proyecto::factory(3)->create()->each(function ($proyecto) {
            $manzanas = \App\Models\Manzana::factory(2)->create([
                'proyecto_id' => $proyecto->id,
            ]);

            // Crear 10 lotes repartidos entre las 2 manzanas
            for ($i = 0; $i < 10; $i++) {
                $manzana = $manzanas->random();
                $lote = \App\Models\Lote::factory()->create([
                    'manzana_id' => $manzana->id,
                    'nombre' => 'Lote '.($i + 1),
                ]);

                // Probabilidad de venta (40%)
                /*
                if (rand(1, 10) <= 4) {
                    $cliente = $clientes->random();

                    // Crear Venta (esto disparará el Observer que cambia el estado a 'apartado')
                    $venta = \App\Models\Venta::create([
                        'cliente_id' => $cliente->id,
                        'lote_id' => $lote->id,
                        'user_id' => $user->id,
                        'monto_total' => $lote->precio,
                        'monto_pagado' => 0,
                        'estado' => 'pendiente',
                    ]);

                    // Simular diferentes tipos de abonos
                    $tipoPago = rand(1, 3);
                    if ($tipoPago == 1) { // Completamente pagado en una cuota
                        \App\Models\Pago::create([
                            'venta_id' => $venta->id,
                            'user_id' => $user->id,
                            'monto' => $venta->monto_total,
                            'fecha_pago' => now(),
                        ]);
                    } elseif ($tipoPago == 2) { // Pagado al 50%
                        \App\Models\Pago::create([
                            'venta_id' => $venta->id,
                            'user_id' => $user->id,
                            'monto' => $venta->monto_total / 2,
                            'fecha_pago' => now()->subDays(5),
                        ]);
                    } else { // Un par de pagos pequeños (ej. 20%)
                        \App\Models\Pago::create([
                            'venta_id' => $venta->id,
                            'user_id' => $user->id,
                            'monto' => $venta->monto_total * 0.1,
                            'fecha_pago' => now()->subDays(10),
                        ]);
                        \App\Models\Pago::create([
                            'venta_id' => $venta->id,
                            'user_id' => $user->id,
                            'monto' => $venta->monto_total * 0.1,
                            'fecha_pago' => now()->subDays(5),
                        ]);
                    }
                }
                */
            }
        });
    }
}
