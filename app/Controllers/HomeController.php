<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Repositories\ContentRepositoryInterface;
use App\Support\Seo;

final class HomeController
{
    public function __construct(
        private readonly ContentRepositoryInterface $content,
        private readonly View $view,
        private readonly Seo $seoBuilder,
    ) {
    }

    public function index(Request $request): Response
    {
        $home = $this->content->home();
        $homeData = $home->all();
        $seo = $homeData['seo'] ?? [];
        $site = $this->content->site();

        return Response::html($this->view->render('home/index', [
            'site' => $site,
            'home' => $home,
            'pageTitle' => $seo['title'] ?? 'Taysir Group Services — Digital, formation & mobilité à Dakar',
            'metaDescription' => $seo['description'] ?? 'Taysir Group Services accompagne les projets digitaux, formation, image, mobilité et commerce depuis Dakar.',
            'canonicalPath' => $seo['canonical'] ?? '/',
            'ogImage' => $seo['image'] ?? 'img/og/home.jpg',
            'ogImageAlt' => $seo['image_alt'] ?? 'Équipe Taysir en réunion de conseil dans un bureau à Dakar.',
            'schemaGraph' => $this->seoBuilder->homeGraph($site, $homeData),
            'bodyClass' => 'home-page',
        ]));
    }
}
