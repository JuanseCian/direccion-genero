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

    /*
    | Clave que deben enviar los sistemas vinculados (Entramados, Prodenya) en el encabezado API-KEY.
    | Es la misma API_KEY que Género usa para consultar a Entramados.
    */
    'api' => [
        'key' => env('API_KEY'),
    ],

    /*
    | Qué se comparte con Prodenya. La marca de IVE siendo menor de edad queda apagada
    | hasta tener el visto bueno legal (Ley 27.610).
    */
    'prodenya' => [
        'compartir_ive' => (bool) env('PRODENYA_COMPARTIR_IVE', false),
    ],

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

];
