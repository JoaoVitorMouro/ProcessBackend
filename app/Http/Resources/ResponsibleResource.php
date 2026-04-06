<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource para transformação de Responsável em JSON.
 *
 * Inclui o campo pivot.notes quando carregado via relacionamento.
 */
class ResponsibleResource extends JsonResource
{
    /**
     * Transforma o recurso em um array JSON.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'role'       => $this->role,
            'department' => $this->department,
            'phone'      => $this->phone,
            'pivot'      => $this->whenPivotLoaded('process_responsible', fn () => [
                'notes' => $this->pivot->notes,
            ]),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
