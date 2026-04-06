<?php

namespace Database\Factories;

use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory para geração de dados fake de Documentos.
 *
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    protected $model = Document::class;

    /**
     * Define o estado padrão do model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'        => fake()->unique()->sentence(3),
            'description' => fake()->paragraph(),
            'file_path'   => null,
            'url'         => fake()->optional()->url(),
            'type'        => fake()->randomElement(['PDF', 'Planilha', 'Link', 'Word']),
        ];
    }
}
