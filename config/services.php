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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // Transcription service configuration
    'transcription' => [
        // Upload webhook endpoint to send files to n8n
        'upload_url' => env('TRANSCRIBE_WEBHOOK_UPLOAD_URL', 'https://automation.nanaska.com/webhook/upload_audio_video'),
        // Callback URL n8n should use to post results back to this app
        'callback_url' => env('TRANSCRIBE_CALLBACK_URL'),
        // Optional shared secret for securing callbacks
        'secret' => env('TRANSCRIBE_WEBHOOK_SECRET'),
    ],

];
