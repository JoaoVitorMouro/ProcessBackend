<?php

namespace Database\Factories;

use App\Models\Area;
use App\Models\Process;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory para geração de dados fake de Processos.
 *
 * @extends Factory<Process>
 */
class ProcessFactory extends Factory
{
    protected $model = Process::class;

    /**
     * Define o estado padrão do model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'area_id'     => Area::factory(),
            'parent_id'   => null,
            'name'        => fake()->unique()->sentence(3),
            'description' => fake()->paragraph(),
            'icon'        => fake()->randomElement(['cog', 'file', 'check', 'users', 'chart-line']),
            'color'       => fake()->hexColor(),
            'type'        => fake()->randomElement(['manual', 'systemic', 'hybrid']),
            'status'      => fake()->randomElement(['active', 'inactive', 'draft', 'deprecated']),
            'priority'    => fake()->randomElement(['low', 'medium', 'high', 'critical']),
            'order'       => fake()->numberBetween(0, 10),
        ];
    }

    /**
     * Cria um processo raiz (sem pai).
     */
    public function root(): static
    {
        return $this->state(fn () => ['parent_id' => null]);
    }

    /**
     * Cria um subprocesso (com pai).
     */
    public function childOf(Process $parent): static
    {
        return $this->state(fn () => [
            'parent_id' => $parent->id,
            'area_id'   => $parent->area_id,
        ]);
    }
}
