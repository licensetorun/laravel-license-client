<?php

return [

    /*
    |--------------------------------------------------------------------------
    | API connection
    |--------------------------------------------------------------------------
    | The base URL of your Licensetorun.com server and the public product id
    | (UUID) shown on the product's page in the dashboard. The license key is
    | the customer's key — usually stored per-tenant, but can default here.
    */

    'api_base' => env('LICENSING_API_BASE', 'https://licensetorun.com'),

    'product_id' => env('LICENSING_PRODUCT_ID'),

    'license_key' => env('LICENSING_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Installation identity
    |--------------------------------------------------------------------------
    | Each install that consumes a seat is identified by an "instance" string.
    | Leave null to derive a stable one from your APP_URL host; override it for
    | multi-tenant apps (e.g. the tenant's domain).
    */

    'instance' => env('LICENSING_INSTANCE'),

    /*
    |--------------------------------------------------------------------------
    | HTTP
    |--------------------------------------------------------------------------
    */

    'timeout' => (int) env('LICENSING_TIMEOUT', 15),

    /*
    |--------------------------------------------------------------------------
    | Validation cache
    |--------------------------------------------------------------------------
    | validate()/isValid() cache their result so you can call them on every
    | request without hammering the API. Set ttl to 0 to disable caching.
    */

    'cache' => [
        'ttl' => (int) env('LICENSING_CACHE_TTL', 60 * 60 * 12), // 12 hours
        'key' => 'licensing.validation',
    ],

    /*
    |--------------------------------------------------------------------------
    | License gate (EnsureLicensed middleware)
    |--------------------------------------------------------------------------
    | When a request hits the gate without a valid license, either abort with
    | this status or redirect to this route name.
    */

    'gate' => [
        'abort_status' => 403,
        'redirect_route' => null, // e.g. 'license.required' — takes precedence over abort
    ],

];
