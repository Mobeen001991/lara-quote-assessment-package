<?php 
return [
    'dummy_url' => 'https://dummyjson.com/quotes',
    'rate_limit' => [
        'max_calls' => env('QUOTES_RATE_MAX', 10),
        'api_window' => env('QUOTES_RATE_WINDOW', 60), // in seconds
    ],
    'route_prefix' => env('QUOTES_ROUTE_PREFIX', 'quotes-assessment'),
    'cache_ttl' => env('QUOTES_CACHE_TTL', 3600),
];