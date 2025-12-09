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

    'schiphol' => [
        'app_id' => env('SCHIPHOL_APP_ID'),
        'app_key' => env('SCHIPHOL_APP_KEY'),
    ],

    'sport_monks' => [
        //'base_uri' => env('SPORT_MONKS_BASE_URI', 'https://soccer.sportmonks.com/api/v2.0/'),
        'base_uri' => env('SPORT_MONKS_BASE_URI', 'https://api.sportmonks.com/v3/football/'),
        'token' => env('SPORT_MONKS_TOKEN'),
    ],

    'tom_tom' => [
        'base_uri' => env('TOM_TOM_BASE_URI', 'https://api.tomtom.com/traffic/services/5/'),
        'api_key' => env('TOM_TOM_API_KEY'),
    ],

    'hockey' => [
        'base_uri' => env('HOCKEY_BASE_URI', 'https://publicaties.hockeyweerelt.nl/mc/'),
    ],

    'f1' => [
        'base_uri' => env('F1_BASE_URI', 'https://f1api.dev/api/'),
    ],

    'padel' => [
        'base_uri' => env('PADEL_BASE_URI', 'https://padelapi.org/api/'),
        'api_key' => env('PADEL_API_KEY'),
    ],

    'hollandse_velden' => [
        'base_uri' => 'https://api.hollandsevelden.nl/competities/2025-2026/',
        'api_key' => env('HOLLANDSE_VELDEN_API_KEY'),
    ],

    'world_cup' => [
        'base_uri' => env('WORLD_CUP_BASE_URI', 'http://api.cup2022.ir/api/v1'),
        'email' => env('WORLD_CUP_EMAIL'),
        'password' => env('WORLD_CUP_PASSWORD'),
    ],

    'knvb_datacentre' => [
        'base_uri' => 'https://api.voetbaldatacentre.nl/api/',
        'token' => env('KNVB_DATACENTRE_API_KEY'),
    ],

    'voetbal_data_centre' => [
        'base_uri' => 'https://data.voetbaldatacentre.nl/',
        'username' => env('VOETBAL_DATA_CENTRE_USERNAME'),
        'password' => env('VOETBAL_DATA_CENTRE_PASSWORD'),
    ],

    'xibo' => [
        'base_uri' => env('XIBO_BASE_URI', 'https://evgtv.eenveiliggevoel.nu/api'),
        'client_id' => env('XIBO_CLIENT_ID'),
        'client_secret' => env('XIBO_CLIENT_SECRET'),
    ],

    'xibo_v4' => [
        'base_uri' => env('XIBO_V4_BASE_URI', 'http://versievier.evgtv.nu:65501/api'),
        'client_id' => env('XIBO_V4_CLIENT_ID'),
        'client_secret' => env('XIBO_V4_CLIENT_SECRET'),
    ],

    'sportlink' => [
        'base_uri' => env('SPORTLINK_URI', 'https://data.sportlink.com/'),
        'api_layout_folder' => env('SPORTLINK_API_LAYOUT_FOLDER', 230),
    ],
];
