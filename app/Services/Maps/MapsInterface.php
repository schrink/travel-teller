<?php

namespace App\Services\Maps;


interface MapsInterface
{
    public function getRoute($origin, $destination, $params = []);
}


