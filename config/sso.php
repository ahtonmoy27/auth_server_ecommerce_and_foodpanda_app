<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SSO JWT Secret Key
    |--------------------------------------------------------------------------
    |
    | This key is used to sign and verify JWT tokens. This MUST be the same
    | across all applications (auth-server, ecommerce-app, foodpanda-app).
    |
    */
    'jwt_secret' => env('SSO_JWT_SECRET', 'sso-super-secret-key-change-in-production'),

    /*
    |--------------------------------------------------------------------------
    | Token Expiry Time
    |--------------------------------------------------------------------------
    |
    | The number of seconds a SSO token remains valid.
    | Default: 300 seconds (5 minutes)
    |
    */
    'token_expiry' => env('SSO_TOKEN_EXPIRY', 300),

    /*
    |--------------------------------------------------------------------------
    | Registered Client Applications
    |--------------------------------------------------------------------------
    |
    | List of registered client applications that can use SSO.
    |
    */
    'clients' => [
        'ecommerce' => [
            'name' => 'Ecommerce App',
            'redirect_uri' => env('ECOMMERCE_URL', 'http://localhost:8001') . '/sso/callback',
        ],
        'foodpanda' => [
            'name' => 'Foodpanda App',
            'redirect_uri' => env('FOODPANDA_URL', 'http://localhost:8002') . '/sso/callback',
        ],
    ],
];
