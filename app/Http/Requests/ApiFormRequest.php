<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Base Form Request para API.
 *
 * Sobrescreve o comportamento padrão de validação do Laravel
 * para retornar respostas JSON em vez de redirects HTML.
 */
class ApiFormRequest extends FormRequest
{
    /**
     * Sempre autoriza a requisição (autenticação tratada via middleware).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Retorna erros de validação em formato JSON (API-friendly).
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Os dados fornecidos são inválidos.',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}
