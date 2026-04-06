<?php

namespace App\Services;

use App\Models\Responsible;
use App\Repositories\Interfaces\ResponsibleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ResponsibleService
{
    public function __construct(protected ResponsibleRepositoryInterface $repository)
    {
    }

    public function getPaginatedResponsibles(int $perPage = 15, ?string $search = null, ?string $department = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $department);
    }

    public function createResponsible(array $data): Responsible
    {
        return $this->repository->create($data);
    }

    public function updateResponsible(Responsible $responsible, array $data): bool
    {
        return $this->repository->update($responsible, $data);
    }

    public function deleteResponsible(Responsible $responsible): bool
    {
        return $this->repository->delete($responsible);
    }

    public function showResponsible(Responsible $responsible): Responsible
    {
        return $this->repository->loadProcesses($responsible);
    }
}
