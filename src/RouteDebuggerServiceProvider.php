<?php

namespace Yamous\RouteDebugger;

use Illuminate\Support\ServiceProvider;
use Yamous\RouteDebugger\Console\RouteDebugCommand;
use Yamous\RouteDebugger\Console\RouteMatchCommand;

class RouteDebuggerServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                RouteDebugCommand::class,
                RouteMatchCommand::class,
            ]);
        }
    }
}
