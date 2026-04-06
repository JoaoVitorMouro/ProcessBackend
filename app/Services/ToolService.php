<?php

namespace App\Services;

use App\Models\Tool;
use App\Repositories\Interfaces\ToolRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ToolService
{
    public function __construct(protected ToolRepositoryInterface $repository)
    {
    }

    public function getPaginatedTools(int $perPage = 15, ?string $search = null, ?string $category = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $category);
    }

    public function createTool(array $data): Tool
    {
        return $this->repository->create($data);
    }

    public function updateTool(Tool $tool, array $data): bool
    {
        return $this->repository->update($tool, $data);
    }

    public function deleteTool(Tool $tool): bool
    {
        return $this->repository->delete($tool);
    }

    public function showTool(Tool $tool): Tool
    {
        return $this->repository->loadProcesses($tool);
    }
}
