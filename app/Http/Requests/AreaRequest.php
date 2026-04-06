<?php

namespace App\Http\Requests;

/**
 * Validação para criação e atualização de Áreas.
 *
 * Regras:
 * - name: obrigatório, string, máximo 255 caracteres
 * - description: opcional, texto
 * - icon: opcional, string
 * - color: opcional, formato hexadecimal (#RRGGBB)
 */
class AreaRequest extends ApiFormRequest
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
            'icon'        => 'nullable|string|max:100',
            'color'       => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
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
            'name.required' => 'O nome da área é obrigatório.',
            'name.max'      => 'O nome da área não pode exceder 255 caracteres.',
            'color.regex'   => 'A cor deve estar no formato hexadecimal (#RRGGBB).',
        ];
    }
}
