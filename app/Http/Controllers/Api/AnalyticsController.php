<?php

namespace App\Http\Controllers\Api;

use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends ApiController
{
    public function __construct(protected AnalyticsService $analyticsService)
    {
    }

    public function insights(): JsonResponse
    {
        $insights = $this->analyticsService->getInsights();

        return $this->success($insights, 'Insights gerados com sucesso.');
    }
}
