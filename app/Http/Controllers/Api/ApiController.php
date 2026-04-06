<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;


class ApiController extends Controller
{
    /**
     *
     *
     * @param mixed $data    
     * @param string $message 
     * @param int $code       
     */
    protected function success(mixed $data = null, string $message = 'Sucesso.', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    /**
     * 
     *
     * @param string $message 
     * @param int $code       
     * @param mixed $errors  
     */
    protected function error(string $message = 'Erro.', int $code = 400, mixed $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}
