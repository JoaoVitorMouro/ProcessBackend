<?php

namespace App\Services;

use App\Models\Area;
use App\Repositories\Interfaces\AreaRepositoryInterface;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Collection;

class AreaService
{
    protected AreaRepositoryInterface $repository;

    public function __construct(AreaRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllAreas(): Collection
    {
        return $this->repository->all();
    }

    public function getPaginatedAreas(int $perPage = 15, string $search = null): Paginator
    {
        return $this->repository->paginate($perPage, $search);
    }

    public function getAreaById(int $id): ?Area
    {
        return $this->repository->findById($id);
    }

    public function getAreaByIdOrFail(int $id): Area
    {
        return $this->repository->findByIdOrFail($id);
    }

    public function createArea(array $data): Area
    {
        // Validações de negócio podem ir aqui
        return $this->repository->create($data);
    }

    public function updateArea(Area $area, array $data): bool
    {
        // Validações de negócio podem ir aqui
        return $this->repository->update($area, $data);
    }

    public function deleteArea(Area $area): bool
    {
        return $this->repository->delete($area);
    }

    public function restoreArea(int $id): bool
    {
        return $this->repository->restore($id);
    }

    public function getAreaTree(Area $area): Area
    {
        return $this->repository->getTree($area);
    }

    public function searchAreas(string $query): Collection
    {
        return $this->repository->search($query);
    }

    public function getAreaStats(): array
    {
        $areas = $this->repository->all();

        return [
            'total' => $areas->count(),
            'with_processes' => $areas->filter(fn ($area) => $area->processes_count > 0)->count(),
            'without_processes' => $areas->filter(fn ($area) => $area->processes_count === 0)->count(),
        ];
    }
}
