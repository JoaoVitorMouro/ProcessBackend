<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource para transformação de Processo em JSON.
 *
 * Formata a saída incluindo metadados hierárquicos (profundidade,
 * contagem de filhos), detalhes do processo e relacionamentos
 * carregados (ferramentas, responsáveis, documentos, subprocessos).
 */
class ProcessResource extends JsonResource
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
            'area_id'     => $this->area_id,
            'parent_id'   => $this->parent_id,
            'name'        => $this->name,
            'description' => $this->description,
            'icon'        => $this->icon,
            'color'       => $this->color,
            'type'        => $this->type,
            'status'      => $this->status,
            'priority'    => $this->priority,
            'order'       => $this->order,

            // Metadados hierárquicos
            'is_root'        => $this->isRoot(),
            'children_count' => $this->whenCounted('children'),

            // Relacionamentos (carregados via eager loading)
            'area'          => new AreaResource($this->whenLoaded('area')),
            'parent'        => new ProcessResource($this->whenLoaded('parent')),
            'children'      => ProcessResource::collection($this->whenLoaded('childrenRecursive')),
            'tools'         => ToolResource::collection($this->whenLoaded('tools')),
            'responsibles'  => ResponsibleResource::collection($this->whenLoaded('responsibles')),
            'documents'     => DocumentResource::collection($this->whenLoaded('documents')),

            'created_at'    => $this->created_at?->toIso8601String(),
            'updated_at'    => $this->updated_at?->toIso8601String(),
        ];
    }
}
