<?php

namespace App\Repositories\Interfaces;

interface AnalyticsRepositoryInterface
{
    public function getDeepProcesses(int $minDepth = 5): array;

    public function getOrphanedToolsCount(): int;

    public function getOrphanedResponsiblesCount(): int;

    public function getAreasDocumentCoverage(): array;

    public function getUnassignedProcessesCount(): int;

    public function getOldDraftsCount(int $days = 30): int;
}
