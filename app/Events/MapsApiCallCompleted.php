<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MapsApiCallCompleted
{
    use Dispatchable;

    public $method;
    public $result;
    public $contextData;
    public $methodHandler;

    public function __construct($method, $result, $contextData, $methodHandler)
    {
        $this->method = $method;
        $this->result = $result;
        $this->contextData = $contextData;
        $this->methodHandler = $methodHandler;
    }
}

