<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\MiddlewareInterface;
use App\Core\Request;
use App\Core\Response;
use App\Services\HtmlOverrides;
use Closure;

final class DevOverridesMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($response->status() !== 200 || str_starts_with($request->path(), '/api')) {
            return $response;
        }

        $content = $response->content();
        if (!str_contains($content, '<html')) {
            return $response;
        }

        $overridden = HtmlOverrides::apply($content, $request->path());
        if ($overridden === $content) {
            return $response;
        }

        return new Response($overridden, $response->status(), [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }
}
