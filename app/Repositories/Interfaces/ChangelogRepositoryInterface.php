<?php

namespace App\Repositories\Interfaces;

use App\Models\Process;
use App\Models\ProcessChange;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ChangelogRepositoryInterface
{
    public function getProcessChanges(Process $process): Collection;

    public function getAllChanges(int $perPage = 50, int $days = 30): LengthAwarePaginator;

    public function findChangeOrFail(int $id): ProcessChange;
}
