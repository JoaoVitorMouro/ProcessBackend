<?php

namespace App\Services;

use App\Models\Process;
use App\Models\ProcessChange;
use App\Repositories\Interfaces\ChangelogRepositoryInterface;

class ChangelogService
{
    public function __construct(protected ChangelogRepositoryInterface $repository)
    {
    }

    public function getProcessChangelog(Process $process): array
    {
        $changes = $this->repository->getProcessChanges($process)->map(function (ProcessChange $change) {
            return [
                'id'         => $change->id,
                'action'     => $change->action,
                'changed_by' => $change->changed_by,
                'description' => $change->description,
                'changes'    => $this->formatChanges($change),
                'created_at' => $change->created_at,
            ];
        });

        return [
            'process_id'    => $process->id,
            'process_name'  => $process->name,
            'changelog'     => $changes,
            'total_changes' => $changes->count(),
        ];
    }

    public function getAllChanges(int $perPage = 50, int $days = 30): array
    {
        $paginator = $this->repository->getAllChanges($perPage, $days);

        return collect($paginator->items())->map(function (ProcessChange $change) {
            return [
                'id'           => $change->id,
                'process_id'   => $change->process_id,
                'process_name' => $change->process?->name ?? 'Removido',
                'action'       => $change->action,
                'changed_by'   => $change->changed_by,
                'description'  => $change->description,
                'changes'      => $this->formatChanges($change),
                'created_at'   => $change->created_at,
            ];
        })->toArray();
    }

    public function restoreVersion(Process $process, ProcessChange $change): Process|string
    {
        if ($change->process_id !== $process->id) {
            return 'Change não pertence a este processo.';
        }

        if (!in_array($change->action, ['updated', 'deleted'])) {
            return 'Apenas updates ou deletes podem ser restaurados.';
        }

        if ($change->action === 'deleted') {
            $process->restore();
            ProcessChange::recordChange(
                $process,
                'restored',
                null,
                null,
                "Restaurado de versão anterior (change #{$change->id})",
                'system'
            );

            return $process;
        }

        if ($change->old_values) {
            $oldValues = $change->old_values;
            $process->update($oldValues);

            ProcessChange::recordChange(
                $process,
                'restored',
                null,
                $process->only(array_keys($oldValues)),
                "Restaurado de versão anterior (change #{$change->id})",
                'system'
            );

            return $process;
        }

        return 'Não há dados antigos para restaurar.';
    }

    private function formatChanges(ProcessChange $change): array
    {
        if ($change->action === 'created') {
            return ['type' => 'created', 'description' => 'Processo criado'];
        }

        if ($change->action === 'deleted') {
            return ['type' => 'deleted', 'description' => 'Processo deletado', 'values' => $change->old_values];
        }

        if ($change->action === 'relations_updated') {
            return $this->formatRelationChanges($change);
        }

        $formatted = [];
        if ($change->action === 'updated' && $change->old_values && $change->new_values) {
            foreach ($change->old_values as $key => $oldValue) {
                if (isset($change->new_values[$key])) {
                    $formatted[$key] = ['from' => $oldValue, 'to' => $change->new_values[$key]];
                }
            }
        }

        return $formatted;
    }

    /**
     * Formata as mudanças de relações (tools, responsibles, documents) num
     * formato from/to legível, similar ao diff de campos diretos.
     */
    private function formatRelationChanges(ProcessChange $change): array
    {
        $formatted = [];
        $labels = [
            'tools'        => 'ferramentas',
            'responsibles' => 'responsáveis',
            'documents'    => 'documentos',
        ];

        $oldValues = $change->old_values ?? [];
        $newValues = $change->new_values ?? [];

        foreach ($labels as $key => $label) {
            $old = $oldValues[$key] ?? null;
            $new = $newValues[$key] ?? null;

            if ($old === null && $new === null) {
                continue;
            }

            $oldNames = collect($old ?? [])->pluck('id')->toArray();
            $newNames = collect($new ?? [])->pluck('id')->toArray();

            $added   = array_values(array_diff($newNames, $oldNames));
            $removed = array_values(array_diff($oldNames, $newNames));

            // Detectar mudanças de notes nos que permaneceram
            $kept = array_intersect($oldNames, $newNames);
            $notesChanged = [];
            foreach ($kept as $id) {
                $oldItem = collect($old)->firstWhere('id', $id);
                $newItem = collect($new)->firstWhere('id', $id);
                $oldNotes = $oldItem['notes'] ?? null;
                $newNotes = $newItem['notes'] ?? null;
                if ($oldNotes !== $newNotes) {
                    $notesChanged[] = [
                        'id'   => $id,
                        'from' => $oldNotes,
                        'to'   => $newNotes,
                    ];
                }
            }

            $formatted[$label] = [
                'from' => $old ?? [],
                'to'   => $new ?? [],
                'added' => $added,
                'removed' => $removed,
                'notes_changed' => $notesChanged,
            ];
        }

        return $formatted;
    }
}
