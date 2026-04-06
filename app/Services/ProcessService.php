<?php

namespace App\Services;

use App\Models\Process;
use App\Models\ProcessChange;
use App\Repositories\Interfaces\ProcessRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProcessService
{
    public function __construct(protected ProcessRepositoryInterface $repository)
    {
    }

    public function getPaginatedProcesses(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function createProcess(array $data, string $changedBy = 'system'): Process
    {
        $relationData = [];
        foreach (['tools', 'responsibles', 'documents'] as $relation) {
            $relationData[$relation] = $data[$relation] ?? [];
            unset($data[$relation]);
        }

        $process = $this->repository->create($data);

        $this->repository->syncRelations($process, $relationData);

        ProcessChange::recordChange(
            $process,
            'created',
            null,
            $data,
            'Processo criado',
            $changedBy
        );

        return $this->repository->loadFullTree($process);
    }

    public function updateProcess(Process $process, array $data, string $changedBy = 'system'): Process
    {
        $relationData = [];
        foreach (['tools', 'responsibles', 'documents'] as $relation) {
            if (array_key_exists($relation, $data)) {
                $relationData[$relation] = $data[$relation] ?? [];
                unset($data[$relation]);
            }
        }

        $oldValues = $process->only(array_keys($data));

        $this->repository->update($process, $data);

        // Registrar changelog de campos diretos do processo
        if (!empty($data)) {
            ProcessChange::recordChange(
                $process,
                'updated',
                $oldValues,
                $data,
                'Processo atualizado',
                $changedBy
            );
        }

        // Sincronizar e registrar changelog de relações (tools, responsibles, documents)
        if (!empty($relationData)) {
            // Carregar relações atuais para comparação antes do sync
            $process->load(['tools', 'responsibles', 'documents']);

            $relationChanges = $this->detectRelationChanges($process, $relationData);

            $this->repository->syncRelations($process, $relationData);

            if (!empty($relationChanges['old']) || !empty($relationChanges['new'])) {
                ProcessChange::recordChange(
                    $process,
                    'relations_updated',
                    $relationChanges['old'],
                    $relationChanges['new'],
                    $this->buildRelationChangeDescription($relationChanges['changed']),
                    $changedBy
                );
            }
        }

        return $this->repository->loadFullTree($process);
    }

    public function deleteProcess(Process $process, string $changedBy = 'system'): void
    {
        ProcessChange::recordChange(
            $process,
            'deleted',
            $process->toArray(),
            null,
            'Processo removido (soft delete)',
            $changedBy
        );

        $this->repository->delete($process);
    }

    public function showProcess(Process $process): Process
    {
        return $this->repository->loadShowRelations($process);
    }

    public function moveProcess(Process $process, array $data): Process|false
    {
        if (isset($data['parent_id'])) {
            if ($data['parent_id'] == $process->id) {
                return false;
            }

            if ($this->repository->isDescendant($process, $data['parent_id'])) {
                return false;
            }
        }

        $updateData = array_filter($data, fn ($v) => $v !== null) + [
            'parent_id' => $data['parent_id'] ?? null,
        ];

        $this->repository->update($process, $updateData);

        return $this->repository->loadFullTree($process);
    }

    /**
     * Detecta alterações nas relações (tools, responsibles, documents) comparando
     * o estado atual do processo com os novos dados recebidos.
     *
     * @return array{old: array, new: array, changed: array<string>}
     */
    private function detectRelationChanges(Process $process, array $relationData): array
    {
        $old = [];
        $new = [];
        $changed = [];

        $labels = [
            'tools'        => 'ferramentas',
            'responsibles' => 'responsáveis',
            'documents'    => 'documentos',
        ];

        foreach (['tools', 'responsibles', 'documents'] as $relation) {
            if (!isset($relationData[$relation])) {
                continue;
            }

            $currentIds = $process->{$relation}()
                ->pluck("{$relation}.id")
                ->sort()
                ->values()
                ->toArray();

            $currentPivot = $process->{$relation}
                ->mapWithKeys(fn ($item) => [
                    $item->id => ['id' => $item->id, 'notes' => $item->pivot->notes ?? null],
                ])
                ->toArray();

            $newPivot = collect($relationData[$relation])
                ->mapWithKeys(fn ($item) => [
                    $item['id'] => ['id' => $item['id'], 'notes' => $item['notes'] ?? null],
                ])
                ->toArray();

            $newIds = collect($relationData[$relation])
                ->pluck('id')
                ->sort()
                ->values()
                ->toArray();

            if ($currentIds !== $newIds || $currentPivot !== $newPivot) {
                $old[$relation] = array_values($currentPivot);
                $new[$relation] = array_values($newPivot);
                $changed[] = $labels[$relation];
            }
        }

        return ['old' => $old, 'new' => $new, 'changed' => $changed];
    }

    /**
     * Monta a descrição legível das relações alteradas.
     */
    private function buildRelationChangeDescription(array $changedRelations): string
    {
        if (empty($changedRelations)) {
            return 'Relações do processo atualizadas';
        }

        $list = implode(', ', $changedRelations);

        return "Relações atualizadas: {$list}";
    }
}
