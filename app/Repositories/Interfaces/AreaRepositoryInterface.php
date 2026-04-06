<?php

namespace App\Repositories\Interfaces;

use App\Models\Area;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Collection;

interface AreaRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15, string $search = null): Paginator;

    public function findById(int $id): ?Area;

    public function findByIdOrFail(int $id): Area;

    public function create(array $data): Area;

    public function update(Area $area, array $data): bool;

    public function delete(Area $area): bool;

    public function restore(int $id): bool;

    public function getTree(Area $area): Area;

    public function search(string $query): Collection;
}
