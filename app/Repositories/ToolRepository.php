<?php

namespace App\Repositories;

use App\Models\Tool;
use App\Repositories\Interfaces\ToolRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ToolRepository implements ToolRepositoryInterface
{
    public function __construct(protected Tool $model)
    {
    }

    public function paginate(int $perPage = 15, ?string $search = null, ?string $category = null): LengthAwarePaginator
    {
        $query = $this->model->query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($category) {
            $query->where('category', $category);
        }

        return $query->orderBy('name')->paginate($perPage);
    }

    public function findByIdOrFail(int $id): Tool
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Tool
    {
        return $this->model->create($data);
    }

    public function update(Tool $tool, array $data): bool
    {
        return $tool->update($data);
    }

    public function delete(Tool $tool): bool
    {
        return $tool->delete();
    }

    public function loadProcesses(Tool $tool): Tool
    {
        return $tool->load('processes');
    }
}
