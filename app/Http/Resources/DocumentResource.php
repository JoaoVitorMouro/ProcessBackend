<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource para transformação de Documento em JSON.
 *
 * Inclui o campo pivot.notes quando carregado via relacionamento.
 */
class DocumentResource extends JsonResource
{
    /**
     * Transforma o recurso em um array JSON.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'file_path'   => $this->file_path,
            'url'         => $this->url,
            'type'        => $this->type,
            'pivot'       => $this->whenPivotLoaded('document_process', fn () => [
                'notes' => $this->pivot->notes,
            ]),
            'created_at'  => $this->created_at?->toIso8601String(),
            'updated_at'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
