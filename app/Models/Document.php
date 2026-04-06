<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model representando um Documento.
 *
 * Registra a documentação associada a processos.
 * Exemplos: "Fluxo de recrutamento", "Guias de entrevista",
 *           "Modelo de avaliação de performance".
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $file_path
 * @property string|null $url
 * @property string|null $type
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Document extends Model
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
        'file_path',
        'url',
        'type',
    ];

    /**
     * Processos aos quais este documento está vinculado.
     */
    public function processes(): BelongsToMany
    {
        return $this->belongsToMany(Process::class, 'document_process')
                    ->withPivot('notes')
                    ->withTimestamps();
    }
}
