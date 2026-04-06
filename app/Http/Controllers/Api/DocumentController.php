<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\DocumentRequest;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use App\Services\DocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentController extends ApiController
{
    public function __construct(protected DocumentService $documentService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 15), 100);
        $documents = $this->documentService->getPaginatedDocuments(
            $perPage,
            $request->query('search'),
            $request->query('type')
        );

        return $this->success(
            DocumentResource::collection($documents)->response()->getData(true),
            'Documentos listados com sucesso.'
        );
    }

    public function store(DocumentRequest $request): JsonResponse
    {
        $document = $this->documentService->createDocument($request->validated());

        return $this->success(
            new DocumentResource($document),
            'Documento criado com sucesso.',
            201
        );
    }

    public function show(Document $document): JsonResponse
    {
        $document = $this->documentService->showDocument($document);

        return $this->success(
            new DocumentResource($document),
            'Documento encontrado.'
        );
    }

    public function update(DocumentRequest $request, Document $document): JsonResponse
    {
        $this->documentService->updateDocument($document, $request->validated());

        return $this->success(
            new DocumentResource($document->fresh()),
            'Documento atualizado com sucesso.'
        );
    }

    public function destroy(Document $document): JsonResponse
    {
        $this->documentService->deleteDocument($document);

        return $this->success(null, 'Documento removido com sucesso.');
    }
}
