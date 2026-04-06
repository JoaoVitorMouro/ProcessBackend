<?php

namespace App\Http\Requests;

/**
 * Validação para criação e atualização de Documentos.
 *
 * Regras:
 * - name: obrigatório, string, máximo 255 caracteres
 * - url: opcional, deve ser URL válida
 * - file_path: opcional, string
 * - type: opcional, string (ex: PDF, Planilha, Link)
 */
class DocumentRequest extends ApiFormRequest
{
    /**
     * Regras de validação.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_path'   => 'nullable|string|max:2048',
            'url'         => 'nullable|url|max:2048',
            'type'        => 'nullable|string|max:100',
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
            'name.required' => 'O nome do documento é obrigatório.',
            'url.url'       => 'A URL informada não é válida.',
        ];
    }
}
