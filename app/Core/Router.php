<?php

declare(strict_types=1);

namespace App\Core;

use InvalidArgumentException;

final class Router
{
    private array $routes = [];
    private array $groupStack = [];
    private $fallback = null;

    public function __construct(private readonly Container $container)
    {
    }

    public function get(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    public function options(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->add('OPTIONS', $path, $handler, $middleware);
    }

    public function group(array $attributes, callable $callback): void
    {
        $this->groupStack[] = $attributes;
        $callback($this);
        array_pop($this->groupStack);
    }

    public function fallback(callable $fallback): void
    {
        $this->fallback = $fallback;
    }

    public function dispatch(Request $request): Response
    {
        $methodNotAllowed = false;
        $requestMethod = $request->method() === 'HEAD' ? 'GET' : $request->method();

        foreach ($this->routes as $route) {
            $parameters = $this->matches($route['path'], $request->path());

            if ($parameters === null) {
                continue;
            }

            if ($route['method'] !== $requestMethod) {
                $methodNotAllowed = true;
                continue;
            }

            $request->setRouteParameters($parameters);
            return $this->runRoute($route, $request);
        }

        if ($methodNotAllowed) {
            return Response::html('Méthode non autorisée.', 405);
        }

        if ($this->fallback !== null) {
            return ($this->fallback)($request);
        }

        return Response::html('Page introuvable.', 404);
    }

    private function add(string $method, string $path, callable|array $handler, array $middleware): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $this->applyGroupPrefix($path),
            'handler' => $handler,
            'middleware' => array_merge($this->groupMiddleware(), $middleware),
        ];
    }

    private function runRoute(array $route, Request $request): Response
    {
        $middleware = array_map(
            fn (mixed $item): MiddlewareInterface => is_string($item) ? $this->container->resolve($item) : $item,
            $route['middleware']
        );

        return (new MiddlewarePipeline())->through($middleware)->then(
            $request,
            fn (Request $currentRequest): Response => $this->callHandler($route['handler'], $currentRequest)
        );
    }

    private function callHandler(callable|array $handler, Request $request): Response
    {
        if (is_array($handler) && is_string($handler[0])) {
            $controller = $this->container->resolve($handler[0]);
            $result = $controller->{$handler[1]}($request);
        } elseif (is_callable($handler)) {
            $result = $handler($request);
        } else {
            throw new InvalidArgumentException('Gestionnaire de route invalide.');
        }

        if ($result instanceof Response) {
            return $result;
        }

        if (is_array($result)) {
            return Response::json($result);
        }

        return Response::html((string) $result);
    }

    private function matches(string $routePath, string $requestPath): ?array
    {
        $parts = preg_split(
            '/(\{[a-zA-Z_][a-zA-Z0-9_]*\})/',
            $routePath,
            -1,
            PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY
        );
        $pattern = '';

        foreach ($parts as $part) {
            if (preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/', $part, $parameter)) {
                $pattern .= '(?P<' . $parameter[1] . '>[^/]+)';
            } else {
                $pattern .= preg_quote($part, '#');
            }
        }

        if (!preg_match('#^' . $pattern . '/?$#', $requestPath, $matches)) {
            return null;
        }

        return array_filter(
            $matches,
            static fn (string|int $key): bool => !is_int($key),
            ARRAY_FILTER_USE_KEY
        );
    }

    private function applyGroupPrefix(string $path): string
    {
        $prefix = '';

        foreach ($this->groupStack as $group) {
            $groupPrefix = trim($group['prefix'] ?? '', '/');

            if ($groupPrefix !== '') {
                $prefix .= '/' . $groupPrefix;
            }
        }

        $fullPath = rtrim($prefix . '/' . ltrim($path, '/'), '/');
        return $fullPath === '' ? '/' : $fullPath;
    }

    private function groupMiddleware(): array
    {
        $middleware = [];

        foreach ($this->groupStack as $group) {
            $middleware = array_merge($middleware, $group['middleware'] ?? []);
        }

        return $middleware;
    }
}
