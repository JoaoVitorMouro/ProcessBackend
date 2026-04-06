<?php

namespace App\Services;

use App\Repositories\Interfaces\DashboardRepositoryInterface;

class DashboardService
{
    public function __construct(protected DashboardRepositoryInterface $repository)
    {
    }

    public function getStats(): array
    {
        return [
            'totals'                 => $this->repository->getTotals(),
            'processes_by_type'      => $this->repository->getProcessesByType(),
            'processes_by_status'    => $this->repository->getProcessesByStatus(),
            'processes_by_priority'  => $this->repository->getProcessesByPriority(),
        ];
    }

    public function getOverview(): array
    {
        return $this->repository->getAreasOverview();
    }
}
