<?php

namespace App\Repositories\Interfaces;

use App\Models\Process;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProcessRepositoryInterface
{
    public function paginate(array $filters, int $perPage = 15): LengthAwarePaginator;

    public function findByIdOrFail(int $id): Process;

    public function create(array $data): Process;

    public function update(Process $process, array $data): bool;

    public function delete(Process $process): bool;

    public function loadFullTree(Process $process): Process;

    public function loadShowRelations(Process $process): Process;

    public function syncRelations(Process $process, array $relations): void;

    public function isDescendant(Process $process, int $targetId): bool;
}
