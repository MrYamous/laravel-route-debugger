<?php

namespace Yamous\RouteDebugger\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;

class RouteMatchCommand extends Command
{
    protected string $signature = 'route:match {uri} {--method=} {--details}';
    protected string $description = 'Help debug routes by inspecting the route definition for a given URI.';

    public function handle(): void
    {
        $uri = trim($this->argument('uri'), '/');
        $method = $this->option('method') ? strtoupper($this->option('method')) : null;

        $routes = collect(Route::getRoutes());

        $matchingRoutes = $routes->filter(fn($route) =>
            preg_match($route->getCompiled()->getRegex(), $uri)
        );

        if ($matchingRoutes->isEmpty()) {
            $this->error("None of the routes match the request /$uri");
            return;
        }

        $results = [];

        foreach ($matchingRoutes as $route) {
            if ($method && !in_array($method, $route->methods())) {
                continue;
            }

            $result = [
                'name' => $route->getName() ?? '[unnamed]',
            ];

            if ($this->option('details')) {
                $result = array_merge($result, [
                    'methods'     => implode('|', $route->methods()),
                    'uri'         => $route->uri(),
                    'controller'  => $route->getActionName(),
                    'middlewares' => implode(', ', $route->gatherMiddleware()),
                ]);
            }

            $results[] = $result;
        }

        if (empty($results)) {
            $this->warn("Routes exist for /$uri but none allow [$method].");
            return;
        }

        foreach ($results as $route) {
            $this->info('Route "' . $route['name'] . '" matches');
            if ($this->option('details')) {
                $this->line(" Path       : " . $route['uri']);
                $this->line(" Methods    : " . $route['methods']);
                $this->line(" Controller : " . $route['controller']);
                $this->line(" Middlewares: " . $route['middlewares']);
                $this->newLine();
            }
        }
    }
}
