<?php

namespace App\Exceptions;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Handler global de exceções para a API.
 *
 * Garante que todas as respostas de erro sejam retornadas
 * em formato JSON padronizado, facilitando o consumo pelo frontend.
 */
class ApiExceptionHandler
{
    /**
     * Registra os handlers de exceção personalizados para rotas API.
     *
     * Deve ser chamado no bootstrap/app.php dentro de withExceptions().
     */
    public static function register(\Illuminate\Foundation\Configuration\Exceptions $exceptions): void
    {
        // Model não encontrado (404)
        $exceptions->renderable(function (ModelNotFoundException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Recurso não encontrado.',
                ], 404);
            }
        });

        // Rota não encontrada (404)
        $exceptions->renderable(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Endpoint não encontrado.',
                ], 404);
            }
        });

        // Erros de validação (422) - já tratado no ApiFormRequest,
        // mas mantém como fallback
        $exceptions->renderable(function (ValidationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Os dados fornecidos são inválidos.',
                    'errors'  => $e->errors(),
                ], 422);
            }
        });
    }
}
