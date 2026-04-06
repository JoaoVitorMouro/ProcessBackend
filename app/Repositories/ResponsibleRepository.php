<?php

namespace App\Repositories;

use App\Models\Responsible;
use App\Repositories\Interfaces\ResponsibleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ResponsibleRepository implements ResponsibleRepositoryInterface
{
    public function __construct(protected Responsible $model)
    {
    }

    public function paginate(int $perPage = 15, ?string $search = null, ?string $department = null): LengthAwarePaginator
    {
        $query = $this->model->query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($department) {
            $query->where('department', $department);
        }

        return $query->orderBy('name')->paginate($perPage);
    }

    public function findByIdOrFail(int $id): Responsible
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Responsible
    {
        return $this->model->create($data);
    }

    public function update(Responsible $responsible, array $data): bool
    {
        return $responsible->update($data);
    }

    public function delete(Responsible $responsible): bool
    {
        return $responsible->delete();
    }

    public function loadProcesses(Responsible $responsible): Responsible
    {
        return $responsible->load('processes');
    }
}
