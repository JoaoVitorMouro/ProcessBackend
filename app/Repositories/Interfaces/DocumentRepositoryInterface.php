<?php

namespace App\Repositories\Interfaces;

use App\Models\Document;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DocumentRepositoryInterface
{
    public function paginate(int $perPage = 15, ?string $search = null, ?string $type = null): LengthAwarePaginator;

    public function findByIdOrFail(int $id): Document;

    public function create(array $data): Document;

    public function update(Document $document, array $data): bool;

    public function delete(Document $document): bool;

    public function loadProcesses(Document $document): Document;
}
