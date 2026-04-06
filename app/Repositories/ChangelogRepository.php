<?php

namespace App\Repositories;

use App\Models\Process;
use App\Models\ProcessChange;
use App\Repositories\Interfaces\ChangelogRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ChangelogRepository implements ChangelogRepositoryInterface
{
    public function __construct(protected ProcessChange $model)
    {
    }

    public function getProcessChanges(Process $process): Collection
    {
        return $process->changes()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getAllChanges(int $perPage = 50, int $days = 30): LengthAwarePaginator
    {
        return $this->model
            ->with('process')
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function findChangeOrFail(int $id): ProcessChange
    {
        return $this->model->findOrFail($id);
    }
}
