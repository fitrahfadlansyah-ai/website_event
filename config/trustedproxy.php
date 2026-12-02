<?php

use Illuminate\Http\Request;

return [
    /*
    |--------------------------------------------------------------------------
    | Trusted Proxy IPs
    |--------------------------------------------------------------------------
    |
    | Set this to the IP address, CIDR range, or comma-separated list of the
    | reverse proxy that terminates TLS in front of the application. Use "*"
    | only when the hosting platform controls and sanitizes forwarded headers.
    |
    */

    'proxies' => env('TRUSTED_PROXIES') ?: null,

    /*
    |--------------------------------------------------------------------------
    | Trusted Forwarded Headers
    |--------------------------------------------------------------------------
    */

    'headers' => Request::HEADER_X_FORWARDED_FOR
        | Request::HEADER_X_FORWARDED_HOST
        | Request::HEADER_X_FORWARDED_PORT
        | Request::HEADER_X_FORWARDED_PROTO
        | Request::HEADER_X_FORWARDED_PREFIX,
];
