<?php

namespace App\Repositories;

use App\Models\Area;
use App\Models\Document;
use App\Models\Process;
use App\Models\Responsible;
use App\Models\Tool;
use App\Repositories\Interfaces\DashboardRepositoryInterface;

class DashboardRepository implements DashboardRepositoryInterface
{
    public function getTotals(): array
    {
        return [
            'areas'          => Area::count(),
            'processes'      => Process::count(),
            'root_processes' => Process::root()->count(),
            'sub_processes'  => Process::whereNotNull('parent_id')->count(),
            'tools'          => Tool::count(),
            'responsibles'   => Responsible::count(),
            'documents'      => Document::count(),
        ];
    }

    public function getProcessesByType(): array
    {
        return [
            'manual'   => Process::ofType('manual')->count(),
            'systemic' => Process::ofType('systemic')->count(),
            'hybrid'   => Process::ofType('hybrid')->count(),
        ];
    }

    public function getProcessesByStatus(): array
    {
        return [
            'active'     => Process::ofStatus('active')->count(),
            'inactive'   => Process::ofStatus('inactive')->count(),
            'draft'      => Process::ofStatus('draft')->count(),
            'deprecated' => Process::ofStatus('deprecated')->count(),
        ];
    }

    public function getProcessesByPriority(): array
    {
        return [
            'low'      => Process::ofPriority('low')->count(),
            'medium'   => Process::ofPriority('medium')->count(),
            'high'     => Process::ofPriority('high')->count(),
            'critical' => Process::ofPriority('critical')->count(),
        ];
    }

    public function getAreasOverview(): array
    {
        return Area::withCount('allProcesses')->get()->map(function (Area $area) {
            return [
                'id'              => $area->id,
                'name'            => $area->name,
                'color'           => $area->color,
                'icon'            => $area->icon,
                'total_processes' => $area->all_processes_count,
                'root_processes'  => $area->processes()->count(),
                'by_type'         => [
                    'manual'   => $area->allProcesses()->ofType('manual')->count(),
                    'systemic' => $area->allProcesses()->ofType('systemic')->count(),
                    'hybrid'   => $area->allProcesses()->ofType('hybrid')->count(),
                ],
                'by_status' => [
                    'active'     => $area->allProcesses()->ofStatus('active')->count(),
                    'inactive'   => $area->allProcesses()->ofStatus('inactive')->count(),
                    'draft'      => $area->allProcesses()->ofStatus('draft')->count(),
                    'deprecated' => $area->allProcesses()->ofStatus('deprecated')->count(),
                ],
            ];
        })->toArray();
    }
}
