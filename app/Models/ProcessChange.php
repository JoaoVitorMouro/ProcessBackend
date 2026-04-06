<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcessChange extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'process_id',
        'action',
        'old_values',
        'new_values',
        'changed_by',
        'description',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    /**
     * Relacionamento com Process
     */
    public function process()
    {
        return $this->belongsTo(Process::class);
    }

    /**
     * Registra uma mudança de processo
     */
    public static function recordChange(
        Process $process,
        string $action,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $description = null,
        string $changedBy = 'system'
    ): self {
        return self::create([
            'process_id' => $process->id,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'changed_by' => $changedBy,
            'description' => $description,
        ]);
    }
}
