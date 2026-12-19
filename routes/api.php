<?php

use App\Controllers\Api\V1\ContactController;
use App\Controllers\Api\V1\ContentController;
use App\Core\Response;
use App\Middleware\CorsMiddleware;
use App\Middleware\SecurityHeadersMiddleware;

$router->group([
    'prefix' => '/api/v1',
    'middleware' => [SecurityHeadersMiddleware::class, CorsMiddleware::class],
], static function ($router): void {
    $router->get('/content/site', [ContentController::class, 'site']);
    $router->get('/content/home', [ContentController::class, 'home']);
    $router->post('/contact', [ContactController::class, 'store']);
    $router->options('/contact', static fn () => new Response('', 204));
});
