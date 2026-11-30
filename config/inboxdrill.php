<?php

return [
    'admin_email' => env('INBOX_ADMIN_EMAIL', 'admin@inboxdrill.local'),

    'sso' => [
        'microsoft' => [
            'issuer' => env('MICROSOFT_SSO_TENANT') ? 'https://login.microsoftonline.com/'.env('MICROSOFT_SSO_TENANT').'/v2.0' : null,
            'client_id' => env('MICROSOFT_SSO_CLIENT_ID'),
            'secret' => env('MICROSOFT_SSO_CLIENT_SECRET'),
        ],
        'oidc' => [
            'issuer' => env('OIDC_ISSUER'),
            'client_id' => env('OIDC_CLIENT_ID'),
            'secret' => env('OIDC_CLIENT_SECRET'),
        ],
    ],

    'smtp_enabled' => env('INBOX_SMTP_ENABLED', false),

    'graph' => [
        'tenant' => env('GRAPH_TENANT_ID'),
        'client_id' => env('GRAPH_CLIENT_ID'),
        'secret' => env('GRAPH_CLIENT_SECRET'),
        'sender' => env('GRAPH_SENDER'),
    ],

    'directory' => [
        'tenant' => env('ENTRA_DIRECTORY_TENANT_ID'),
        'client_id' => env('ENTRA_DIRECTORY_CLIENT_ID'),
        'secret' => env('ENTRA_DIRECTORY_CLIENT_SECRET'),
    ],

    'ai' => [
        'key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4.1-mini'),
    ],
];
