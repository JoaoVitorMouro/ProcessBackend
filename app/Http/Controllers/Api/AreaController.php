<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\AreaRequest;
use App\Http\Resources\AreaResource;
use App\Models\Area;
use App\Services\AreaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AreaController extends ApiController
{
    public function __construct(protected AreaService $areaService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $perPage = min((int) $request->query('per_page', 15), 100);

        $areas = $this->areaService->getPaginatedAreas($perPage, $search);

        return $this->success(
            AreaResource::collection($areas)->response()->getData(true),
            'Áreas listadas com sucesso.'
        );
    }

    public function store(AreaRequest $request): JsonResponse
    {
        $area = $this->areaService->createArea($request->validated());

        return $this->success(
            new AreaResource($area),
            'Área criada com sucesso.',
            201
        );
    }

    public function show(Area $area): JsonResponse
    {
        $area->load('processes.childrenRecursive')
             ->loadCount('allProcesses');

        return $this->success(
            new AreaResource($area),
            'Área encontrada.'
        );
    }

    public function update(AreaRequest $request, Area $area): JsonResponse
    {
        $this->areaService->updateArea($area, $request->validated());

        return $this->success(
            new AreaResource($area->fresh()),
            'Área atualizada com sucesso.'
        );
    }

    public function destroy(Area $area): JsonResponse
    {
        $this->areaService->deleteArea($area);

        return $this->success(null, 'Área removida com sucesso.');
    }

    public function tree(Area $area): JsonResponse
    {
        $area = $this->areaService->getAreaTree($area);
        $area->loadCount('allProcesses');

        return $this->success(
            new AreaResource($area),
            'Árvore de processos carregada.'
        );
    }
}
