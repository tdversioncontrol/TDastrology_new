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

    // The item ID must identify TDastrology on the license server.
    'license_validator' => [
        'url' => env('LICENSE_VALIDATOR_URL', 'https://license.tdcatalog.com/home/validator'),
        'item_id' => env('LICENSE_VALIDATOR_ITEM_ID', '87054867'),
        'required' => env('LICENSE_REQUIRED', false),
        'connect_timeout' => env('LICENSE_VALIDATOR_CONNECT_TIMEOUT', 5),
        'timeout' => env('LICENSE_VALIDATOR_TIMEOUT', 30),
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
    'firebase' => [
        'apiKey' => "AIzaSyBhLpbzdhHERzz1P7g6r7Uu968i5OsATlY",
        'authDomain' => "tdastrologyuser.firebaseapp.com",
        'databaseURL' => "https://tdastrologyuser-default-rtdb.firebaseio.com",
        'projectId' => "tdastrologyuser",
        'storageBucket' => "tdastrologyuser.firebasestorage.app",
        'messagingSenderId' => "952910690378",
        'appId' => "1:952910690378:web:c2b1dd601131ca1fd68eb3",
        'measurementId' => "G-R70X3057Z0",
    ],
    'zego' => [
    'appID' => env('ZEGO_APP_ID'),
    'serverSecret' => env('ZEGO_SERVER_SECRET'),
    ],
];
