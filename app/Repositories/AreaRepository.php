<?php

namespace App\Repositories;

use App\Models\Area;
use App\Repositories\Interfaces\AreaRepositoryInterface;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Collection;

class AreaRepository implements AreaRepositoryInterface
{
    protected Area $model;

    public function __construct(Area $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model->withCount('allProcesses')->get();
    }

    public function paginate(int $perPage = 15, string $search = null): Paginator
    {
        $query = $this->model->withCount('allProcesses');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        return $query->paginate($perPage);
    }

    public function findById(int $id): ?Area
    {
        return $this->model->find($id);
    }

    public function findByIdOrFail(int $id): Area
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Area
    {
        return $this->model->create($data);
    }

    public function update(Area $area, array $data): bool
    {
        return $area->update($data);
    }

    public function delete(Area $area): bool
    {
        return $area->delete();
    }

    public function restore(int $id): bool
    {
        return $this->model->withTrashed()->findOrFail($id)->restore();
    }

    public function getTree(Area $area): Area
    {
        return $area->load([
            'processes' => function ($query) {
                $query->whereNull('parent_id')->orderBy('name');
            },
            'processes.childrenRecursive' => function ($query) {
                $query->orderBy('name');
            },
        ]);
    }

    public function search(string $query): Collection
    {
        return $this->model
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->limit(20)
            ->get();
    }
}
