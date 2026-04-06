<?php

namespace App\Repositories;

use App\Models\Area;
use App\Models\Process;
use App\Models\Responsible;
use App\Models\Tool;
use App\Repositories\Interfaces\AnalyticsRepositoryInterface;

class AnalyticsRepository implements AnalyticsRepositoryInterface
{
    public function getDeepProcesses(int $minDepth = 5): array
    {
        return Process::withoutTrashed()
            ->whereNotNull('parent_id')
            ->get()
            ->filter(fn (Process $p) => $p->getDepth() >= $minDepth)
            ->map(fn (Process $p) => [
                'id'    => $p->id,
                'name'  => $p->name,
                'depth' => $p->getDepth(),
            ])
            ->values()
            ->toArray();
    }

    public function getOrphanedToolsCount(): int
    {
        return Tool::withoutTrashed()
            ->whereDoesntHave('processes')
            ->count();
    }

    public function getOrphanedResponsiblesCount(): int
    {
        return Responsible::withoutTrashed()
            ->whereDoesntHave('processes')
            ->count();
    }

    public function getAreasDocumentCoverage(): array
    {
        return Area::withoutTrashed()->get()->map(function (Area $area) {
            $totalProcesses = $area->allProcesses()->count();
            $documentsCount = $area->allProcesses()
                ->join('document_process', 'processes.id', '=', 'document_process.process_id')
                ->distinct('processes.id')
                ->count();

            return [
                'area_id'         => $area->id,
                'area_name'       => $area->name,
                'total_processes' => $totalProcesses,
                'coverage'        => $totalProcesses > 0 ? round(($documentsCount / $totalProcesses) * 100, 1) : 0,
            ];
        })->toArray();
    }

    public function getUnassignedProcessesCount(): int
    {
        return Process::withoutTrashed()
            ->whereDoesntHave('responsibles')
            ->count();
    }

    public function getOldDraftsCount(int $days = 30): int
    {
        return Process::withoutTrashed()
            ->where('status', 'draft')
            ->where('created_at', '<', now()->subDays($days))
            ->count();
    }
}
