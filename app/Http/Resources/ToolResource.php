<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource para transformação de Ferramenta em JSON.
 *
 * Inclui o campo pivot.notes quando carregado via relacionamento.
 */
class ToolResource extends JsonResource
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
            'url'         => $this->url,
            'icon'        => $this->icon,
            'category'    => $this->category,
            'pivot'       => $this->whenPivotLoaded('process_tool', fn () => [
                'notes' => $this->pivot->notes,
            ]),
            'created_at'  => $this->created_at?->toIso8601String(),
            'updated_at'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
