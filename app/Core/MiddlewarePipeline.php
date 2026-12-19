<?php

declare(strict_types=1);

namespace App\Core;

use Closure;

final class MiddlewarePipeline
{
    private array $middleware = [];

    public function through(array $middleware): self
    {
        $this->middleware = $middleware;
        return $this;
    }

    public function then(Request $request, Closure $destination): Response
    {
        $pipeline = array_reduce(
            array_reverse($this->middleware),
            static fn (Closure $next, MiddlewareInterface $middleware): Closure =>
                static fn (Request $currentRequest): Response => $middleware->handle($currentRequest, $next),
            $destination
        );

        return $pipeline($request);
    }
}
