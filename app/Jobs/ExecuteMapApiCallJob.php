<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\Maps\MapsInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use App\Events\MapsApiCallCompleted;

class ExecuteMapApiCallJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $method;
    protected $params;
    protected $provider;
    protected $contextData;
    protected $methodHandler;

    public function __construct($method, array $params = [], $contextData = [], $provider = null, $methodHandler = null)
    {
        $this->method = $method;
        $this->params = $params;
        $this->contextData = $contextData;
        $this->provider = $provider;
        $this->methodHandler = $methodHandler;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(MapsInterface $mapsService)
    {
        try {
            $result = call_user_func_array([$mapsService, $this->method], $this->params);
            Log::info("Result of {$this->method} call");

            // Fetch the output handler for the current map service
            $serviceKey = array_keys(config('maps.services'))[array_search(get_class($mapsService), array_column(config('maps.services'), 'driver'))];

            $outputHandlerClass = config("maps.services.{$serviceKey}.output_handler");
            Log::info("Output handler class: " . $outputHandlerClass);
            if ($outputHandlerClass) {
                $outputHandler = new $outputHandlerClass;
                $handlerMethod = 'handle' . ucfirst($this->method); // e.g. handleGetRoute

                if (method_exists($outputHandler, $handlerMethod)) {
                    $handledOutput = $outputHandler->$handlerMethod($result);

                    // Fire the MapsApiCallCompleted event with method, result, and contextData
                    event(new MapsApiCallCompleted($this->method, $handledOutput, $this->contextData, $this->methodHandler));
                }
            }
        } catch (\Exception $e) {
            Log::error('Error in ExecuteMapApiCallJob: ' . $e->getMessage());
        }

        return $result;
    }

    public function failed( $exception)
    {
        Log::error('Error in ExecuteMapApiCallJob: ' . $exception->getMessage());
    }
}
