<?php
declare(strict_types=1);

namespace Darsenne;

final class Router
{
    private array $routes = [];
    private $notFoundHandler;

    public function add(string $path, callable $handler): void
    {
        $this->routes[$this->normalizePath($path)] = $handler;
    }

    public function setNotFound(callable $handler): void
    {
        $this->notFoundHandler = $handler;
    }

    public function dispatch(string $requestPath): void
    {
        $normalized = $this->normalizePath($requestPath);

        if (isset($this->routes[$normalized])) {
            ($this->routes[$normalized])($normalized);
            return;
        }

        if ($this->notFoundHandler !== null) {
            ($this->notFoundHandler)($normalized);
            return;
        }

        http_response_code(404);
        echo 'Page not found.';
    }

    private function normalizePath(string $path): string
    {
        $clean = '/' . trim($path, '/');
        return $clean === '/' ? '/' : rtrim($clean, '/');
    }
}
