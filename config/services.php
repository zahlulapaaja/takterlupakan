<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'sso_bps' => [
        'base_url'     => env('SSO_BPS_BASE_URL', 'https://accounts.bps.go.id'),
        'realm'        => env('SSO_BPS_REALM', 'pegawai'),
        'client_id'    => env('SSO_BPS_CLIENT_ID'),
        'client_secret' => env('SSO_BPS_CLIENT_SECRET'),
        'redirect_uri' => env('SSO_BPS_REDIRECT_URI', 'http://localhost:8000/sso'),
    ],
];
