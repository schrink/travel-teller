<?php

return [
    'default' => env('MAPS_SERVICE', 'google'),

    'services' => [
        'google' => [
            'driver' => App\Services\Maps\Providers\GoogleMapsService::class,
            'output_handler' => App\Services\Maps\OutputHandlers\GoogleMapsOutputHandler::class,
            // ... any other Google-specific configurations
        ],
        // ... other map service configurations
    ],

    'methods' => [
        'getRoute' => env('GET_ROUTE_SERVICE', 'google'),
        // ... other method-specific service bindings
    ],
];
