<?php

/**
 * Configuração de CORS (Cross-Origin Resource Sharing).
 *
 * Permite que o frontend (rodando em outro domínio/porta)
 * se comunique com a API REST do backend.
 *
 * Em produção, restrinja 'allowed_origins' apenas aos
 * domínios autorizados do frontend.
 */
return [

    /*
    |--------------------------------------------------------------------------
    | Paths que devem ter CORS habilitado
    |--------------------------------------------------------------------------
    */
    'paths' => ['api/*'],

    /*
    |--------------------------------------------------------------------------
    | Métodos HTTP permitidos
    |--------------------------------------------------------------------------
    */
    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Origens permitidas
    |--------------------------------------------------------------------------
    | Em desenvolvimento: ['*'] permite todas as origens.
    | Em produção: especifique o domínio do frontend, ex: ['https://app.empresa.com']
    */
    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Headers permitidos
    |--------------------------------------------------------------------------
    */
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | Suporte a credentials (cookies, auth headers)
    |--------------------------------------------------------------------------
    */
    'supports_credentials' => false,
];
