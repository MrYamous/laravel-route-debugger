<?php

namespace Yamous\RouteDebugger;

use Illuminate\Support\ServiceProvider;
use Yamous\RouteDebugger\Console\RouteDebugCommand;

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
            ]);
        }
    }
}
