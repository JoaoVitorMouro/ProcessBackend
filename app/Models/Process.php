<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 *
 * @property int $id
 * @property int $area_id
 * @property int|null $parent_id
 * @property string $name
 * @property string|null $description
 * @property string|null $icon
 * @property string|null $color
 * @property string $type          manual|systemic|hybrid
 * @property string $status        active|inactive|draft|deprecated
 * @property string $priority      low|medium|high|critical
 * @property int $order
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Process extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Atributos que podem ser preenchidos via mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'area_id',
        'parent_id',
        'name',
        'description',
        'icon',
        'color',
        'type',
        'status',
        'priority',
        'order',
    ];

    /**
     * Casting de atributos para tipos nativos do PHP.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }

    // ─── Relacionamentos ──────────────────────────────────────────────

    /**
     * Área à qual este processo pertence.
     */
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    /**
     * Processo pai (null se for processo raiz).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Process::class, 'parent_id');
    }

    /**
     * Subprocessos diretos (filhos imediatos).
     */
    public function children(): HasMany
    {
        return $this->hasMany(Process::class, 'parent_id')->orderBy('order');
    }

    /**
     * Subprocessos recursivos (carrega toda a sub-árvore).
     * Utiliza eager loading recursivo do Eloquent.
     */
    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
    }

    /**
     * Ancestrais recursivos (caminho até a raiz).
     */
    public function parentRecursive(): BelongsTo
    {
        return $this->parent()->with('parentRecursive');
    }

    /**
     * Ferramentas/sistemas utilizados neste processo.
     */
    public function tools(): BelongsToMany
    {
        return $this->belongsToMany(Tool::class, 'process_tool')
                    ->withPivot('notes')
                    ->withTimestamps();
    }

    /**
     * Pessoas/equipes responsáveis por este processo.
     */
    public function responsibles(): BelongsToMany
    {
        return $this->belongsToMany(Responsible::class, 'process_responsible')
                    ->withPivot('notes')
                    ->withTimestamps();
    }

    /**
     * Documentação associada a este processo.
     */
    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'document_process')
                    ->withPivot('notes')
                    ->withTimestamps();
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    /**
     * Filtra apenas processos raiz (sem processo pai).
     */
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Filtra por status.
     */
    public function scopeOfStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Filtra por tipo (manual, systemic, hybrid).
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Filtra por prioridade.
     */
    public function scopeOfPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    // ─── Helpers ──────────────────────────────────────────────────────

    /**
     * Verifica se o processo é raiz (não tem pai).
     */
    public function isRoot(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Retorna a profundidade do processo na árvore hierárquica.
     * Processo raiz = 0, filho direto = 1, etc.
     */
    public function getDepth(): int
    {
        $depth = 0;
        $current = $this;

        while ($current->parent_id !== null) {
            $depth++;
            $current = $current->parent;
        }

        return $depth;
    }

    /**
     * Relacionamento com histórico de mudanças
     */
    public function changes()
    {
        return $this->hasMany(ProcessChange::class);
    }

    /**
     * Ex: ["Recrutamento e Seleção", "Entrevistas", "Entrevista Técnica"]
     *
     * @return array<string>
     */
    public function getBreadcrumb(): array
    {
        $breadcrumb = [$this->name];
        $current = $this;

        while ($current->parent_id !== null) {
            $current = $current->parent;
            array_unshift($breadcrumb, $current->name);
        }

        return $breadcrumb;
    }
}
