<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model representando uma Área da empresa.
 *
 * Cada área agrupa processos relacionados a um departamento ou setor.
 * Exemplos: Área de Pessoas, Financeiro, Tecnologia, Operações.
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $icon
 * @property string|null $color
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Area extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Atributos que podem ser preenchidos via mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'icon',
        'color',
    ];

    /**
     * Retorna todos os processos raiz pertencentes a esta área.
     * Processos raiz são aqueles que não possuem processo pai (parent_id = null).
     *
     * @return HasMany<Process>
     */
    public function processes(): HasMany
    {
        return $this->hasMany(Process::class)->whereNull('parent_id');
    }

    /**
     * Retorna TODOS os processos da área (incluindo subprocessos).
     *
     * @return HasMany<Process>
     */
    public function allProcesses(): HasMany
    {
        return $this->hasMany(Process::class);
    }
}
