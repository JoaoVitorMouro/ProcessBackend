<?php

namespace App\Http\Requests;

/**
 * Validação para criação e atualização de Ferramentas.
 *
 * Regras:
 * - name: obrigatório, string, máximo 255 caracteres
 * - url: opcional, deve ser URL válida
 * - category: opcional, string
 */
class ToolRequest extends ApiFormRequest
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
            'url'         => 'nullable|url|max:2048',
            'icon'        => 'nullable|string|max:100',
            'category'    => 'nullable|string|max:255',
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
            'name.required' => 'O nome da ferramenta é obrigatório.',
            'url.url'       => 'A URL informada não é válida.',
        ];
    }
}
