<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ProcessRequest;
use App\Http\Resources\ProcessResource;
use App\Models\Process;
use App\Services\ProcessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProcessController extends ApiController
{
    public function __construct(protected ProcessService $processService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['area_id', 'parent_id', 'status', 'type', 'priority', 'search']);
        $filters['root_only'] = $request->boolean('root_only');

        if ($request->has('parent_id')) {
            $filters['parent_id'] = $request->query('parent_id');
        }

        $perPage = min((int) $request->query('per_page', 15), 100);
        $processes = $this->processService->getPaginatedProcesses($filters, $perPage);

        return $this->success(
            ProcessResource::collection($processes)->response()->getData(true),
            'Processos listados com sucesso.'
        );
    }

    public function store(ProcessRequest $request): JsonResponse
    {
        $changedBy = $request->header('X-User-Name', 'system');
        $process = $this->processService->createProcess($request->validated(), $changedBy);

        return $this->success(
            new ProcessResource($process),
            'Processo criado com sucesso.',
            201
        );
    }

    public function show(Process $process): JsonResponse
    {
        $process = $this->processService->showProcess($process);

        return $this->success(
            new ProcessResource($process),
            'Processo encontrado.'
        );
    }

    public function update(ProcessRequest $request, Process $process): JsonResponse
    {
        $changedBy = $request->header('X-User-Name', 'system');
        $process = $this->processService->updateProcess($process, $request->validated(), $changedBy);

        return $this->success(
            new ProcessResource($process),
            'Processo atualizado com sucesso.'
        );
    }

    public function destroy(Process $process): JsonResponse
    {
        $changedBy = request()->header('X-User-Name', 'system');
        $this->processService->deleteProcess($process, $changedBy);

        return $this->success(null, 'Processo removido com sucesso.');
    }

    public function move(Request $request, Process $process): JsonResponse
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:processes,id',
            'area_id'   => 'nullable|exists:areas,id',
            'order'     => 'nullable|integer|min:0',
        ]);

        $result = $this->processService->moveProcess($process, $validated);

        if ($result === false) {
            return $this->error('Não é possível mover um processo para dentro de si mesmo ou de seus subprocessos.', 422);
        }

        return $this->success(
            new ProcessResource($result),
            'Processo movido com sucesso.'
        );
    }

    public function breadcrumb(Process $process): JsonResponse
    {
        return $this->success([
            'breadcrumb' => $process->getBreadcrumb(),
            'depth'      => $process->getDepth(),
        ], 'Breadcrumb gerado.');
    }
}
