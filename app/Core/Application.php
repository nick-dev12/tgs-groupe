<?php

declare(strict_types=1);

namespace App\Core;

use App\Repositories\ContentRepositoryInterface;
use App\Repositories\FileContentRepository;
use Throwable;

final class Application
{
    private readonly Container $container;
    private readonly Router $router;

    public function __construct(private readonly array $config)
    {
        $this->container = new Container();
        $this->container->instance(Container::class, $this->container);
        $this->container->set(ContentRepositoryInterface::class, static fn (): FileContentRepository => new FileContentRepository(base_path('data')));

        $this->router = new Router($this->container);
        $this->registerFallback();
        $this->loadRoutes();
    }

    public function run(): void
    {
        $request = Request::capture(app_base_path());

        try {
            $response = $this->router->dispatch($request);
        } catch (Throwable $exception) {
            $response = $this->handleException($exception);
        }

        $response->send();
    }

    private function loadRoutes(): void
    {
        $router = $this->router;
        require base_path('routes/web.php');
        require base_path('routes/api.php');
    }

    private function registerFallback(): void
    {
        $this->router->fallback(function (Request $request): Response {
            $view = $this->container->get(View::class);

            return Response::html($view->render('errors/404', [
                'site' => $this->container->get(ContentRepositoryInterface::class)->site(),
                'pageTitle' => 'Page introuvable',
                'metaDescription' => 'La page demandée est introuvable.',
                'robots' => 'noindex,follow',
            ]), 404);
        });
    }

    private function handleException(Throwable $exception): Response
    {
        $logDirectory = base_path('storage/logs');
        if (!is_dir($logDirectory)) {
            mkdir($logDirectory, 0775, true);
        }

        error_log(
            '[' . date('c') . '] ' . $exception::class . ' : ' . $exception->getMessage() . PHP_EOL . $exception->getTraceAsString() . PHP_EOL,
            3,
            $logDirectory . '/app.log'
        );

        if (($this->config['debug'] ?? false) === true) {
            return Response::html(
                '<h1>Erreur applicative</h1><pre>' . e($exception->getMessage() . PHP_EOL . $exception->getTraceAsString()) . '</pre>',
                500
            );
        }

        try {
            $view = $this->container->get(View::class);
            $site = null;

            try {
                $site = $this->container->get(ContentRepositoryInterface::class)->site();
            } catch (Throwable) {
                $site = null;
            }

            return Response::html($view->render('errors/500', [
                'site' => $site,
                'pageTitle' => 'Erreur interne',
                'metaDescription' => 'Une erreur interne est survenue.',
                'robots' => 'noindex,nofollow',
            ], $site === null ? null : 'layouts/main'), 500);
        } catch (Throwable) {
            return Response::html('Une erreur interne est survenue.', 500);
        }
    }
}
