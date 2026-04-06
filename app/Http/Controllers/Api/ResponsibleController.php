<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ResponsibleRequest;
use App\Http\Resources\ResponsibleResource;
use App\Models\Responsible;
use App\Services\ResponsibleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResponsibleController extends ApiController
{
    public function __construct(protected ResponsibleService $responsibleService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 15), 100);
        $responsibles = $this->responsibleService->getPaginatedResponsibles(
            $perPage,
            $request->query('search'),
            $request->query('department')
        );

        return $this->success(
            ResponsibleResource::collection($responsibles)->response()->getData(true),
            'Responsáveis listados com sucesso.'
        );
    }

    public function store(ResponsibleRequest $request): JsonResponse
    {
        $responsible = $this->responsibleService->createResponsible($request->validated());

        return $this->success(
            new ResponsibleResource($responsible),
            'Responsável criado com sucesso.',
            201
        );
    }

    public function show(Responsible $responsible): JsonResponse
    {
        $responsible = $this->responsibleService->showResponsible($responsible);

        return $this->success(
            new ResponsibleResource($responsible),
            'Responsável encontrado.'
        );
    }

    public function update(ResponsibleRequest $request, Responsible $responsible): JsonResponse
    {
        $this->responsibleService->updateResponsible($responsible, $request->validated());

        return $this->success(
            new ResponsibleResource($responsible->fresh()),
            'Responsável atualizado com sucesso.'
        );
    }

    public function destroy(Responsible $responsible): JsonResponse
    {
        $this->responsibleService->deleteResponsible($responsible);

        return $this->success(null, 'Responsável removido com sucesso.');
    }
}
