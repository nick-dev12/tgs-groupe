<?php

use App\Controllers\Api\V1\ContactController;
use App\Controllers\Api\V1\ContentController;
use App\Controllers\DeveloperController;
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

    $router->post('/developer/request', [DeveloperController::class, 'requestAccess']);
    $router->post('/developer/verify', [DeveloperController::class, 'verifyCode']);
    $router->post('/developer/logout', [DeveloperController::class, 'logout']);
    $router->post('/developer/save', [DeveloperController::class, 'saveOverride']);
    $router->post('/developer/reset', [DeveloperController::class, 'resetOverride']);
    $router->post('/developer/upload', [DeveloperController::class, 'uploadImage']);
});
