<?php

namespace Yamous\RouteDebugger\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;

class RouteDebugCommand extends Command
{
    protected string $signature = 'route:debug {name}';
    protected string $description = 'Display information about a route.';

    public function handle(): void
    {
        $name = $this->argument('name');

        $routes = collect(Route::getRoutes());
        $route = $routes->first(fn($r) => $r->getName() === $name);

        if (!$route) {
            $this->error("None of the routes match the name [$name]");
            return;
        }

        $this->info('Route "' . $name . '" details');
        $this->line(" Path       : " . $route->uri());
        $this->line(" Methods    : " . implode('|', $route->methods()));
        $this->line(" Controller : " . $route->getActionName());
        $this->line(" Middlewares: " . implode(', ', $route->gatherMiddleware()));
    }
}