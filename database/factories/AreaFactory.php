<?php

namespace Database\Factories;

use App\Models\Area;
use Illuminate\Database\Eloquent\Factories\Factory;

class AreaFactory extends Factory
{
    protected $model = Area::class;

    /**
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'        => fake()->unique()->company() . ' - ' . fake()->randomElement([
                'Pessoas', 'Financeiro', 'TI', 'Operações', 'Comercial', 'Marketing',
            ]),
            'description' => fake()->sentence(),
            'icon'        => fake()->randomElement(['users', 'dollar-sign', 'code', 'cogs', 'chart-bar']),
            'color'       => fake()->hexColor(),
        ];
    }
}
