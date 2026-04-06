<?php

namespace App\Repositories\Interfaces;

interface DashboardRepositoryInterface
{
    public function getTotals(): array;

    public function getProcessesByType(): array;

    public function getProcessesByStatus(): array;

    public function getProcessesByPriority(): array;

    public function getAreasOverview(): array;
}
