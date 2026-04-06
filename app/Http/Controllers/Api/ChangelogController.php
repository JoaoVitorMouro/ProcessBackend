<?php

namespace App\Http\Controllers\Api;

use App\Models\Process;
use App\Models\ProcessChange;
use App\Services\ChangelogService;
use Illuminate\Http\JsonResponse;

class ChangelogController extends ApiController
{
    public function __construct(protected ChangelogService $changelogService)
    {
    }

    public function processChangelog(Process $process): JsonResponse
    {
        $data = $this->changelogService->getProcessChangelog($process);

        return $this->success($data, 'Histórico de mudanças carregado.');
    }

    public function allChanges(): JsonResponse
    {
        $perPage = min((int) request()->query('per_page', 50), 100);
        $days = (int) request()->query('days', 30);

        $data = $this->changelogService->getAllChanges($perPage, $days);

        return $this->success($data, 'Histórico geral de mudanças.');
    }

    public function restore(Process $process, ProcessChange $change): JsonResponse
    {
        $result = $this->changelogService->restoreVersion($process, $change);

        if (is_string($result)) {
            $code = match ($result) {
                'Change não pertence a este processo.' => 403,
                'Apenas updates ou deletes podem ser restaurados.' => 400,
                default => 400,
            };

            return $this->error($result, $code);
        }

        return $this->success($result, 'Processo restaurado com sucesso.');
    }
}
