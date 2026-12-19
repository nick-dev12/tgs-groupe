<?php
$navigation = $site->navigation();
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = app_base_path();

if ($basePath !== '' && str_starts_with($requestPath, $basePath)) {
    $requestPath = substr($requestPath, strlen($basePath)) ?: '/';
}

$currentPath = '/' . trim($requestPath, '/');
$currentPath = $currentPath === '/' ? '/' : rtrim($currentPath, '/');
?>
<header class="site-header" data-header>
    <div class="header-inner">
        <a class="brand" href="<?= e(url('/')) ?>" aria-label="Accueil Taysir Group Services">
            <img class="brand-logo" src="<?= e(asset('img/taysir-logo.png')) ?>" alt="Taysir Group Services" width="150" height="72">
        </a>

        <nav class="desktop-nav" aria-label="Navigation principale">
            <?php foreach ($navigation as $item): ?>
                <?php $isActive = $currentPath === rtrim($item['url'], '/'); ?>
                <a href="<?= e(url($item['url'])) ?>" title="<?= e($item['label']) ?>"<?= $isActive ? ' class="is-active" aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
            <?php endforeach; ?>
        </nav>

        <a class="header-cta magnetic" href="<?= e(url('/#contact')) ?>">
            <span>Parler à un expert</span>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>

        <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Ouvrir le menu">
            <span></span><span></span>
        </button>
    </div>

    <div class="mobile-panel" id="mobile-menu" data-mobile-panel>
        <nav aria-label="Navigation mobile">
            <?php foreach ($navigation as $item): ?>
                <?php $isActive = $currentPath === rtrim($item['url'], '/'); ?>
                <a href="<?= e(url($item['url'])) ?>"<?= $isActive ? ' class="is-active" aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
            <?php endforeach; ?>
            <a class="mobile-contact" href="<?= e(url('/#contact')) ?>">Démarrer un projet</a>
        </nav>
    </div>
</header>
