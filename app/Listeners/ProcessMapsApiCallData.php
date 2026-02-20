<?php

namespace App\Listeners;

use App\Events\MapsApiCallCompleted;
use App\Services\Maps\MapsApiCallLogic;
use Illuminate\Support\Facades\Log;

class ProcessMapsApiCallData
{
    protected $apiCallLogic;

    public function __construct(MapsApiCallLogic $apiCallLogic)
    {
        $this->apiCallLogic = $apiCallLogic;
    }

    public function handle(MapsApiCallCompleted $event)
    {

        $processedData = $this->apiCallLogic->processMethod(
            $event->method,
            $event->result,
            $event->contextData,
            $event->methodHandler
        );

        // Use the processed data as needed (e.g., save to the database, update UI, etc.)

    }
}

