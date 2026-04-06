<?php

namespace App\Services;

use App\Models\Document;
use App\Repositories\Interfaces\DocumentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DocumentService
{
    public function __construct(protected DocumentRepositoryInterface $repository)
    {
    }

    public function getPaginatedDocuments(int $perPage = 15, ?string $search = null, ?string $type = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $type);
    }

    public function createDocument(array $data): Document
    {
        return $this->repository->create($data);
    }

    public function updateDocument(Document $document, array $data): bool
    {
        return $this->repository->update($document, $data);
    }

    public function deleteDocument(Document $document): bool
    {
        return $this->repository->delete($document);
    }

    public function showDocument(Document $document): Document
    {
        return $this->repository->loadProcesses($document);
    }
}
