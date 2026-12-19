<?php

use App\Controllers\HomeController;
use App\Controllers\SeoController;
use App\Controllers\ServiceController;
use App\Middleware\SecurityHeadersMiddleware;

$router->group(['middleware' => [SecurityHeadersMiddleware::class]], static function ($router): void {
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/sitemap.xml', [SeoController::class, 'sitemap']);
    $router->get('/robots.txt', [SeoController::class, 'robots']);
    $router->get('/services/{slug}', [ServiceController::class, 'show']);
});
