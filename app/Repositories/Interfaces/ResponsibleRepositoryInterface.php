<?php

namespace App\Repositories\Interfaces;

use App\Models\Responsible;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ResponsibleRepositoryInterface
{
    public function paginate(int $perPage = 15, ?string $search = null, ?string $department = null): LengthAwarePaginator;

    public function findByIdOrFail(int $id): Responsible;

    public function create(array $data): Responsible;

    public function update(Responsible $responsible, array $data): bool;

    public function delete(Responsible $responsible): bool;

    public function loadProcesses(Responsible $responsible): Responsible;
}
