<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model representando uma Ferramenta ou Sistema.
 *
 * Registra as ferramentas utilizadas nos processos da empresa.
 * Exemplos: Trello, Notion, SAP, Sistema de Folha de Pagamento.
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $url
 * @property string|null $icon
 * @property string|null $category
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Tool extends Model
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
        'url',
        'icon',
        'category',
    ];

    /**
     * Processos que utilizam esta ferramenta.
     */
    public function processes(): BelongsToMany
    {
        return $this->belongsToMany(Process::class, 'process_tool')
                    ->withPivot('notes')
                    ->withTimestamps();
    }
}
