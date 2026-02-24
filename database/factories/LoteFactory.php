<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lote>
 */
class LoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => 'Lote ' . $this->faker->numberBetween(1, 1000),
            'descripcion' => $this->faker->sentence(),
            'superficie' => $this->faker->randomFloat(2, 100, 500),
            'precio' => $this->faker->randomFloat(2, 10000, 50000),
            'lote_estado_id' => 1, // Por defecto disponible
        ];
    }
}
