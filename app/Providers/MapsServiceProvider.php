<?php

namespace App\Providers;

use App\Services\Maps\Providers\GoogleMapsService;
use Illuminate\Support\ServiceProvider;
use App\Services\Maps\MapsInterface;

class MapsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */


    public function register()
    {
        $this->app->singleton(MapsInterface::class, function ($app) {
            $serviceKey = config('maps.default');
            $serviceClass = config("maps.services.{$serviceKey}.driver");
            return new $serviceClass;
        });

        // For method-specific bindings
        $this->app->when(GoogleMapsService::class)
            ->needs(MapsInterface::class)
            ->give(function ($app) {
                $method = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['function'];
                $service = config("maps.methods.{$method}", config('maps.default'));
                $driver = config("maps.services.{$service}.driver");
                return new $driver;
            });
    }


    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
