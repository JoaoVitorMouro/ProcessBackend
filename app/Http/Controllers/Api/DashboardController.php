<?php

namespace App\Http\Controllers\Api;

use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class DashboardController extends ApiController
{
    public function __construct(protected DashboardService $dashboardService)
    {
    }

    public function stats(): JsonResponse
    {
        $stats = $this->dashboardService->getStats();

        return $this->success($stats, 'Estatísticas carregadas.');
    }

    public function overview(): JsonResponse
    {
        $overview = $this->dashboardService->getOverview();

        return $this->success($overview, 'Visão geral carregada.');
    }
}
