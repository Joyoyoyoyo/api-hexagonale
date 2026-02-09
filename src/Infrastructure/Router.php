<?php

namespace App\Infrastructure;

use App\Infrastructure\Logger;

class Router
{
    private array $routes = [];

    public function __construct(
        private Logger $logger
    ) {}

    public function addRoute(string $method, string $path, callable $handler): void
    {
        // On transforme le chemin en regex (ex: /stores/:id devient /stores/(\d+))
        $pattern = preg_replace('#/:id#', '/(\d+)', $path);
        $pattern = preg_replace('#/:status#', '/(open|closed)', $pattern);
        $this->routes[] = [
            'method' => $method,
            'pattern' => '#^' . $pattern . '$#',
            'handler' => $handler
        ];
    }

    public function handle(string $method, string $uri): void
    {
        $this->logger->info("Incoming Request", [
            'method' => $method,
            'uri' => $uri,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ]);
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $uri, $matches)) {
                array_shift($matches); // On enlève le premier élément (l'URL complète)
                
                // On appelle le handler avec les paramètres trouvés (ex: l'ID)
                call_user_func_array($route['handler'], $matches);
                return;
            }
        }

        http_response_code(404);
        echo json_encode(['error' => 'Route non trouvée']);
    }
}