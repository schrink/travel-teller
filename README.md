## Maps API Call Handling Architecture

This README provides an overview of the architecture for handling map service API calls in your TripTeller backend application. The architecture includes the following components:

1. MapsInterface: An interface that defines the contract for map service methods.
2. MapsApiCallLogic: A class responsible for processing API call results based on the method and controller context.
3. Maps Providers: Classes that implement the MapsInterface for different map service providers (e.g., Google Maps).
4. OutputHandlers: Classes responsible for processing the output of specific map service methods.
5. ExecuteMapApiCallJob: A job that executes map service API calls and triggers further processing.
6. ProcessMapsApiCallData: A listener that processes the API call data after execution.

```
1. Controller Method
   |
   | - Dispatch Job
   v
2. ExecuteMapApiCallJob
   |
   | - Call Map Service Method
   v
3. MapsService Provider (e.g., GoogleMapsService)
   |
   | - Handle API Call
   v
4. MapsApiCallLogic
   |
   | - Process Method (Optional)
   v
5. Output Handler (e.g., GoogleMapsOutputHandler)
   |
   | - Handle API Call Result
   v
6. ProcessMapsApiCallData Listener
   |
   | - Process MapsApiCallCompleted Event
   v
7. MapsApiCallCompleted Event
   |
   | - Call ProcessMethod in MapsApiCallLogic
   v
8. MapsApiCallLogic
   |
   | - Process Method
   v
9. Controller (Receive Processed Data)

```
### Usage Example

To execute a map service API call and handle the result, follow these steps:

1. Define the API call method, parameters, context data, and an optional provider or method handler:

```php
$method = 'getRoute';
$params = ['origin' => 'Belgrade', 'destination' => 'Valjevo', 'params' => []];
$contextData = ['tripId' => 2, 'user' => auth()->user()];
//$contextData = null; // If no context data is needed
//$provider = 'google'; // If you want to use a specific provider
$methodHandler = 'getRouteForTrip'; // If you want to use a specific method handler

// Dispatch the ExecuteMapApiCallJob
dispatch(new ExecuteMapApiCallJob($method, $params, $contextData ?? null, $provider ?? null, $methodHandler ?? null));
```

2. The `ExecuteMapApiCallJob` job will execute the specified method using the appropriate map service provider. The result of the API call will be processed and passed to the corresponding output handler.

3. The `ProcessMapsApiCallData` listener will process the API call data, including the method, result, context data, and method handler, using the `MapsApiCallLogic` class.

### Adding New Methods to MapsInterface

To add a new method to the `MapsInterface`, follow these steps:

1. Open the `MapsInterface` file (`app/Services/Maps/MapsInterface.php`).
2. Define the new method in the interface, along with its parameters.

Example:
```php
namespace App\Services\Maps;

interface MapsInterface
{
    // Existing method
    public function getRoute($origin, $destination, $params = []);

    // New method
    public function newMapMethod($param1, $param2, $params = []);
}
```

3. Implement the new method in the corresponding provider class (e.g., `GoogleMapsService`) and define its functionality.

### Adding New API Providers

To add a new map service provider, follow these steps:

1. Create a new provider class that implements the `MapsInterface`.
2. Define the required methods in the provider class, providing the necessary functionality for each method.

Example:
```php
namespace App\Services\Maps\Providers;

use App\Services\Maps\MapsInterface;

class NewMapServiceProvider implements MapsInterface
{
    // Implement the required methods
    public function getRoute($origin, $destination, $params = [])
    {
        // Implement the getRoute method for the new provider
    }
}
```

3. Configure the new provider in your `config/maps.php` configuration file, specifying the driver, output handler, and any other relevant settings.

### Important Notes

- The `MapsApiCallLogic` class provides a central location for processing API call results based on the method and controller context. You can add custom logic for each method and controller combination as needed.
- You can optionally pass a method handler to the `ExecuteMapApiCallJob` to specify a custom processing method within the `MapsApiCallLogic` class.
- The `ProcessMapsApiCallData` listener handles the processing of API call data and utilizes the `MapsApiCallLogic` class to process the results.

This architecture provides a flexible and extensible approach for handling map service API calls, allowing you to add new methods and providers while maintaining a clear separation of concerns.


## Maps API Call Configuration

Here's an explanation of the `config/maps.php` configuration file:

```php
<?php

return [
    // The default map service to use
    'default' => env('MAPS_SERVICE', 'google'),

    // Configurations for different map service providers
    'services' => [
        'google' => [
            // The driver class that implements the MapsInterface for Google Maps
            'driver' => App\Services\Maps\Providers\GoogleMapsService::class,
            
            // The output handler class for processing Google Maps API call results
            'output_handler' => App\Services\Maps\OutputHandlers\GoogleMapsOutputHandler::class,
            
            // ... any other Google-specific configurations
        ],
        // ... other map service configurations
    ],

    // Method-specific service bindings
    'methods' => [
        // Bind the 'getRoute' method to a specific service provider
        'getRoute' => env('GET_ROUTE_SERVICE', 'google'),
        // ... other method-specific service bindings
    ],
];
```

Explanation of Configuration Options:

- `default`: Specifies the default map service provider to use. You can set this value in your `.env` file using the `MAPS_SERVICE` key. If not specified, 'google' will be used as the default.

- `services`: Defines configurations for different map service providers. Each service configuration consists of:
  - `driver`: The fully qualified class name of the provider that implements the `MapsInterface` for the specific map service.
  - `output_handler`: The fully qualified class name of the output handler that processes the API call results for the specific map service.

- `methods`: Specifies method-specific service bindings. For example, you can bind the `getRoute` method to a specific service provider using this configuration. The value is obtained from the `.env` file using the specified key (`GET_ROUTE_SERVICE` in this case).

By utilizing the `config/maps.php` configuration file, you can easily switch between different map service providers, define method-specific service bindings, and configure the output handlers for processing API call results. This central configuration file helps keep your codebase organized and makes it easy to manage various aspects of your map service integration.
