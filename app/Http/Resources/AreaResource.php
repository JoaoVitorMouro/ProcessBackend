<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource para transformação de Área em JSON.
 *
 * Formata a saída da Área incluindo a contagem de processos
 * e, opcionalmente, a árvore completa de processos.
 */
class AreaResource extends JsonResource
{
    /**
     * Transforma o recurso em um array JSON.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'description'      => $this->description,
            'icon'             => $this->icon,
            'color'            => $this->color,
            'processes_count'  => $this->whenCounted('allProcesses'),
            'processes'        => ProcessResource::collection($this->whenLoaded('processes')),
            'created_at'       => $this->created_at?->toIso8601String(),
            'updated_at'       => $this->updated_at?->toIso8601String(),
        ];
    }
}
