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

    'mdbg' => [
        // Defaults match Angular environment.ts (Facility GIS working source).
        'api_url' => env('MDBG_API_URL', env('SMARTCITY_API_URL', 'http://175.139.242.50/web-serviceMDBG/public/api')),
        'geoserver_base_url' => env('MDBG_GEOSERVER_BASE_URL', 'http://175.139.242.50'),
        'geoserver_wms_url' => env('MDBG_GEOSERVER_WMS_URL', 'http://175.139.242.50/geoserver/MDBG/wms'),
        'geoserver_wfs_url' => env('MDBG_GEOSERVER_WFS_URL', 'http://175.139.242.50/geoserver/MDBG/ows'),
        'upload_file_url' => env('MDBG_UPLOAD_FILE_URL', 'http://175.139.242.50/web-serviceMDBG/public/api/upload_file'),
        'image_url' => env('MDBG_IMAGE_URL', env('SMARTCITY_IMAGE_URL', 'http://175.139.242.50/smartx_mdbg_img')),
        'epbt_url' => env('MDBG_EPBT_URL', env('SMARTCITY_EPBT_URL', env('EPBT_URL', 'http://175.139.242.50/epbtMDBG'))),
        'local_image_url' => env('MDBG_LOCAL_IMAGE_URL', env('SMARTCITY_ICON_URL', 'http://175.139.242.50/mdbg_icon')),
    ],

    'google' => [
        'maps_api_key' => env('GOOGLE_MAPS_API_KEY'),
    ],

];
