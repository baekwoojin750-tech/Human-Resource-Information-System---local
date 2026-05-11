<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Collabora Internal URL
    |--------------------------------------------------------------------------
    | Used SERVER-SIDE ONLY (never sent to the browser).
    | This is the Docker/internal hostname Collabora fetches documents from.
    | Typically http://nginx (so Collabora can reach back to the Laravel app
    | via the internal network to fetch the WOPI document).
    |
    */
    'internal_url' => env('COLLABORA_INTERNAL_URL', 'http://nginx'),

    /*
    |--------------------------------------------------------------------------
    | Collabora Public URL  (browser-facing)
    |--------------------------------------------------------------------------
    | The origin the BROWSER uses to reach the /lool/ endpoint.
    |
    | • Leave EMPTY (default) when nginx proxies /lool/ on the SAME host as
    |   your Laravel app.  generateCollaboraUrl() will produce a relative
    |   /lool/?WOPISrc=... path, the browser sends it to the current origin,
    |   and nginx forwards it to Collabora internally — no port mismatch.
    |
    | • Set to a full origin (e.g. https://office.example.com) ONLY when
    |   Collabora is exposed on a DIFFERENT domain/subdomain than the app.
    |
    | !! Do NOT set this to http://localhost:8888 or any raw Collabora port !!
    |    That bypasses nginx and causes 404s because /lool/ only exists behind
    |    the proxy, not directly on the Collabora container port.
    |
    */
    'public_url' => env('COLLABORA_PUBLIC_URL', ''),

    /*
    |--------------------------------------------------------------------------
    | Collabora Server URL
    |--------------------------------------------------------------------------
    | The base URL for Collabora requests. Since nginx proxies /lool/ requests
    | to the Collabora container, this should be empty to use relative URLs
    | from the current host.
    |
    */
    'server_url' => env('COLLABORA_SERVER_URL', ''),

];