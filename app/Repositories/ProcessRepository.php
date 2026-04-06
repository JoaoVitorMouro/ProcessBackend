<?php

namespace App\Repositories;

use App\Models\Process;
use App\Repositories\Interfaces\ProcessRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProcessRepository implements ProcessRepositoryInterface
{
    public function __construct(protected Process $model)
    {
    }

    public function paginate(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['area', 'tools', 'responsibles', 'documents'])
            ->withCount('children');

        if (isset($filters['area_id'])) {
            $query->where('area_id', $filters['area_id']);
        }

        if (array_key_exists('parent_id', $filters)) {
            $parentId = $filters['parent_id'];
            if ($parentId === null || $parentId === 'null' || $parentId === '') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $parentId);
            }
        }

        if (!empty($filters['root_only'])) {
            $query->root();
        }

        if (!empty($filters['status'])) {
            $query->ofStatus($filters['status']);
        }

        if (!empty($filters['type'])) {
            $query->ofType($filters['type']);
        }

        if (!empty($filters['priority'])) {
            $query->ofPriority($filters['priority']);
        }

        if (!empty($filters['search'])) {
            $query->where('name', 'like', "%{$filters['search']}%");
        }

        return $query->orderBy('order')->orderBy('name')->paginate($perPage);
    }

    public function findByIdOrFail(int $id): Process
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Process
    {
        return $this->model->create($data);
    }

    public function update(Process $process, array $data): bool
    {
        return $process->update($data);
    }

    public function delete(Process $process): bool
    {
        return $process->delete();
    }

    public function loadFullTree(Process $process): Process
    {
        return $process->load([
            'area',
            'childrenRecursive.tools',
            'childrenRecursive.responsibles',
            'childrenRecursive.documents',
            'tools',
            'responsibles',
            'documents',
        ]);
    }

    public function loadShowRelations(Process $process): Process
    {
        return $process->load([
            'area',
            'parent',
            'childrenRecursive.tools',
            'childrenRecursive.responsibles',
            'childrenRecursive.documents',
            'tools',
            'responsibles',
            'documents',
        ])->loadCount('children');
    }

    public function syncRelations(Process $process, array $relations): void
    {
        foreach (['tools', 'responsibles', 'documents'] as $relation) {
            if (isset($relations[$relation])) {
                $syncData = collect($relations[$relation])->mapWithKeys(fn ($item) => [
                    $item['id'] => ['notes' => $item['notes'] ?? null],
                ])->toArray();
                $process->{$relation}()->sync($syncData);
            }
        }
    }

    public function isDescendant(Process $process, int $targetId): bool
    {
        $children = $this->model->where('parent_id', $process->id)->pluck('id');

        foreach ($children as $childId) {
            if ($childId == $targetId) {
                return true;
            }
            $child = $this->model->find($childId);
            if ($child && $this->isDescendant($child, $targetId)) {
                return true;
            }
        }

        return false;
    }
}
