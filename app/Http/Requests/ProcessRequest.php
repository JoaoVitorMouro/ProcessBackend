<?php

namespace App\Http\Requests;

/**
 * Validação para criação e atualização de Processos.
 *
 * Regras:
 * - area_id: obrigatório, deve existir na tabela areas
 * - parent_id: opcional, deve existir na tabela processes
 * - name: obrigatório, string, máximo 255 caracteres
 * - type: deve ser manual, systemic ou hybrid
 * - status: deve ser active, inactive, draft ou deprecated
 * - priority: deve ser low, medium, high ou critical
 * - tools: array opcional de IDs de ferramentas a vincular
 * - responsibles: array opcional de IDs de responsáveis a vincular
 * - documents: array opcional de IDs de documentos a vincular
 */
class ProcessRequest extends ApiFormRequest
{
    /**
     * Regras de validação.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'area_id'     => 'required|exists:areas,id',
            'parent_id'   => 'nullable|exists:processes,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:100',
            'color'       => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'type'        => 'nullable|in:manual,systemic,hybrid',
            'status'      => 'nullable|in:active,inactive,draft,deprecated',
            'priority'    => 'nullable|in:low,medium,high,critical',
            'order'       => 'nullable|integer|min:0',

            // Sincronização de relacionamentos many-to-many
            'tools'                => 'nullable|array',
            'tools.*.id'           => 'required_with:tools|exists:tools,id',
            'tools.*.notes'        => 'nullable|string',

            'responsibles'             => 'nullable|array',
            'responsibles.*.id'        => 'required_with:responsibles|exists:responsibles,id',
            'responsibles.*.notes'     => 'nullable|string',

            'documents'                => 'nullable|array',
            'documents.*.id'           => 'required_with:documents|exists:documents,id',
            'documents.*.notes'        => 'nullable|string',
        ];
    }

    /**
     * Mensagens de erro customizadas.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'area_id.required' => 'A área é obrigatória.',
            'area_id.exists'   => 'A área informada não existe.',
            'parent_id.exists' => 'O processo pai informado não existe.',
            'name.required'    => 'O nome do processo é obrigatório.',
            'name.max'         => 'O nome do processo não pode exceder 255 caracteres.',
            'type.in'          => 'O tipo deve ser: manual, systemic ou hybrid.',
            'status.in'        => 'O status deve ser: active, inactive, draft ou deprecated.',
            'priority.in'      => 'A prioridade deve ser: low, medium, high ou critical.',
            'color.regex'      => 'A cor deve estar no formato hexadecimal (#RRGGBB).',
        ];
    }
}
