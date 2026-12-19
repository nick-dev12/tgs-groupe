<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Repositories\ContentRepositoryInterface;
use App\Support\Seo;

final class ServiceController
{
    public function __construct(
        private readonly ContentRepositoryInterface $content,
        private readonly View $view,
        private readonly Seo $seoBuilder,
    ) {
    }

    public function show(Request $request): Response
    {
        $slug = (string) $request->route('slug', '');
        $service = $this->content->service($slug);
        $site = $this->content->site();

        if ($service === null) {
            return Response::html($this->view->render('errors/404', [
                'site' => $site,
                'pageTitle' => 'Page introuvable',
                'metaDescription' => 'La page demandée est introuvable.',
                'robots' => 'noindex,follow',
            ]), 404);
        }

        $seo = $service['seo'] ?? [];

        return Response::html($this->view->render('services/' . $service['template'], [
            'site' => $site,
            'service' => $service,
            'pageTitle' => $seo['title'] ?? $service['name'] . ' — Taysir Group Services',
            'metaDescription' => $seo['description'] ?? $service['lead'] ?? 'Découvrez l’univers du service ' . ($service['name'] ?? 'Taysir') . '.',
            'canonicalPath' => $seo['canonical'] ?? '/services/' . $slug,
            'ogImage' => $seo['image'] ?? 'img/og/home.jpg',
            'ogImageAlt' => $seo['image_alt'] ?? $service['image'][1] ?? 'Univers du service ' . ($service['name'] ?? 'Taysir') . '.',
            'schemaGraph' => $this->seoBuilder->serviceGraph($site, $service),
        ]));
    }
}
