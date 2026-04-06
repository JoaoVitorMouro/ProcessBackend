<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model representando um Responsável (pessoa ou equipe).
 *
 * Registra as pessoas ou equipes responsáveis por processos.
 * Exemplos: "Equipe de Recrutamento", "Departamento de RH".
 *
 * @property int $id
 * @property string $name
 * @property string|null $email
 * @property string|null $role
 * @property string|null $department
 * @property string|null $phone
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Responsible extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Atributos que podem ser preenchidos via mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'department',
        'phone',
    ];

    /**
     * Processos aos quais este responsável está vinculado.
     */
    public function processes(): BelongsToMany
    {
        return $this->belongsToMany(Process::class, 'process_responsible')
                    ->withPivot('notes')
                    ->withTimestamps();
    }
}
