<?php

namespace App\Http\Requests;

/**
 * Validação para criação e atualização de Responsáveis.
 *
 * Regras:
 * - name: obrigatório, string, máximo 255 caracteres
 * - email: opcional, deve ser email válido
 */
class ResponsibleRequest extends ApiFormRequest
{
    /**
     * Regras de validação.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'email'      => 'nullable|email|max:255',
            'role'       => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'phone'      => 'nullable|string|max:50',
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
            'name.required' => 'O nome do responsável é obrigatório.',
            'email.email'   => 'O email informado não é válido.',
        ];
    }
}
