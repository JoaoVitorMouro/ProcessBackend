<?php

namespace Database\Factories;

use App\Models\Tool;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory para geração de dados fake de Ferramentas.
 *
 * @extends Factory<Tool>
 */
class ToolFactory extends Factory
{
    protected $model = Tool::class;

    /**
     * Define o estado padrão do model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'        => fake()->unique()->company() . ' Tool',
            'description' => fake()->sentence(),
            'url'         => fake()->url(),
            'icon'        => fake()->randomElement(['trello', 'notion', 'slack', 'jira']),
            'category'    => fake()->randomElement(['Gestão de Projetos', 'Comunicação', 'Documentação', 'ERP']),
        ];
    }
}
