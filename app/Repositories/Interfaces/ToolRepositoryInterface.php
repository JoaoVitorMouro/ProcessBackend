<?php

namespace App\Repositories\Interfaces;

use App\Models\Tool;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ToolRepositoryInterface
{
    public function paginate(int $perPage = 15, ?string $search = null, ?string $category = null): LengthAwarePaginator;

    public function findByIdOrFail(int $id): Tool;

    public function create(array $data): Tool;

    public function update(Tool $tool, array $data): bool;

    public function delete(Tool $tool): bool;

    public function loadProcesses(Tool $tool): Tool;
}
