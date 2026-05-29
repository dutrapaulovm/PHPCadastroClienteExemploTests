<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler)
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler)
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $uri, string $method)
    {
        // Remove a query string da URI se houver
        $parsedUri = parse_url($uri, PHP_URL_PATH);

        if (isset($this->routes[$method][$parsedUri])) {
            $handler = $this->routes[$method][$parsedUri];
            $controllerName = $handler[0];
            $methodName = $handler[1];

            $controller = new $controllerName();
            if (method_exists($controller, $methodName)) {
                $controller->$methodName();
            } else {
                echo "Método $methodName não encontrado em $controllerName";
            }
        } else {
            http_response_code(404);
            echo "<h1>404 - Página não encontrada</h1>";
        }
    }
}
