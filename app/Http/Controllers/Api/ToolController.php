<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ToolRequest;
use App\Http\Resources\ToolResource;
use App\Models\Tool;
use App\Services\ToolService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ToolController extends ApiController
{
    public function __construct(protected ToolService $toolService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 15), 100);
        $tools = $this->toolService->getPaginatedTools(
            $perPage,
            $request->query('search'),
            $request->query('category')
        );

        return $this->success(
            ToolResource::collection($tools)->response()->getData(true),
            'Ferramentas listadas com sucesso.'
        );
    }

    public function store(ToolRequest $request): JsonResponse
    {
        $tool = $this->toolService->createTool($request->validated());

        return $this->success(
            new ToolResource($tool),
            'Ferramenta criada com sucesso.',
            201
        );
    }

    public function show(Tool $tool): JsonResponse
    {
        $tool = $this->toolService->showTool($tool);

        return $this->success(
            new ToolResource($tool),
            'Ferramenta encontrada.'
        );
    }

    public function update(ToolRequest $request, Tool $tool): JsonResponse
    {
        $this->toolService->updateTool($tool, $request->validated());

        return $this->success(
            new ToolResource($tool->fresh()),
            'Ferramenta atualizada com sucesso.'
        );
    }

    public function destroy(Tool $tool): JsonResponse
    {
        $this->toolService->deleteTool($tool);

        return $this->success(null, 'Ferramenta removida com sucesso.');
    }
}
