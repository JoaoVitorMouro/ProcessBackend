<?php

namespace Database\Factories;

use App\Models\Responsible;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory para geração de dados fake de Responsáveis.
 *
 * @extends Factory<Responsible>
 */
class ResponsibleFactory extends Factory
{
    protected $model = Responsible::class;

    /**
     * Define o estado padrão do model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'       => fake()->name(),
            'email'      => fake()->unique()->safeEmail(),
            'role'       => fake()->jobTitle(),
            'department' => fake()->randomElement(['RH', 'TI', 'Financeiro', 'Operações']),
            'phone'      => fake()->phoneNumber(),
        ];
    }
}
