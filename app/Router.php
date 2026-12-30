<?php
declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $callback): void
    {
        $this->routes[$method][$path] = $callback;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        $callback = $this->routes[$method][$path] ?? null;

        if ($callback === null) {
            http_response_code(404);
            echo 'Page introuvable';
            return;
        }

        $callback();
    }
}