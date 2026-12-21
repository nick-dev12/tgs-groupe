<?php
$siteName = 'Taysir Group Services';
if (isset($site) && is_object($site) && method_exists($site, 'brand')) {
    $brand = $site->brand();
    $siteName = $brand['name'] ?? $siteName;
}

$pageTitle = $pageTitle ?? $siteName;
$pageDescription = $metaDescription ?? 'Taysir Group Services accompagne les projets digitaux, formation, image, mobilité et commerce depuis Dakar.';
$robots = $robots ?? 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1';
$canonicalUrl = null;

if (isset($canonicalPath) && is_string($canonicalPath) && trim($canonicalPath) !== '') {
    $canonicalUrl = absolute_url($canonicalPath);
}

$ogType = $ogType ?? 'website';
$ogImagePath = $ogImage ?? 'img/og/home.jpg';
$ogImageUrl = preg_match('#^https?://#i', (string) $ogImagePath)
    ? (string) $ogImagePath
    : absolute_asset((string) $ogImagePath);
$ogImageAlt = $ogImageAlt ?? 'Équipe Taysir en réunion de conseil dans un bureau à Dakar.';
$schemaJson = null;

if (isset($schemaGraph) && is_array($schemaGraph) && $schemaGraph !== []) {
    $schemaJson = json_encode(
        $schemaGraph,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="<?= e($robots) ?>">
    <meta name="author" content="<?= e($siteName) ?>">
    <meta name="theme-color" content="#f4f6fa">
    <?php if ($canonicalUrl !== null): ?>
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <?php endif; ?>
    <meta property="og:locale" content="fr_FR">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <?php if ($canonicalUrl !== null): ?>
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <?php endif; ?>
    <meta property="og:image" content="<?= e($ogImageUrl) ?>">
    <?php if (str_starts_with($ogImageUrl, 'https://')): ?>
    <meta property="og:image:secure_url" content="<?= e($ogImageUrl) ?>">
    <?php endif; ?>
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e($ogImageAlt) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImageUrl) ?>">
    <meta name="twitter:image:alt" content="<?= e($ogImageAlt) ?>">
    <link rel="icon" type="image/png" href="<?= e(asset('img/taysir-favicon.png')) ?>">
    <script src="<?= e(versioned_asset('js/early.js')) ?>"></script>
    <link rel="preload" href="<?= e(versioned_asset('css/app.css')) ?>" as="style">
    <link rel="stylesheet" href="<?= e(versioned_asset('css/app.css')) ?>">
    <script src="<?= e(versioned_asset('js/app.js')) ?>" defer></script>
    <?php if ($schemaJson !== null && $schemaJson !== false): ?>
    <script type="application/ld+json"><?= $schemaJson ?></script>
    <?php endif; ?>
</head>
<body class="<?= e($bodyClass ?? '') ?>">
    <a class="skip-link" href="#contenu">Aller au contenu</a>
    <div class="page-atmosphere" aria-hidden="true"></div>
    <?= $this->partial('partials/header', ['site' => $site]) ?>
    <main id="contenu">
        <?= $content ?>
    </main>
    <?= $this->partial('partials/footer', ['site' => $site]) ?>
    <div class="toast" data-toast role="status" aria-live="polite"></div>
    <?php
    $devSession = \App\Services\DeveloperAuth::current();
    if ($devSession):
        $devUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $devBase = app_base_path();
        if ($devBase !== '' && str_starts_with($devUri, $devBase)) {
            $devUri = substr($devUri, strlen($devBase)) ?: '/';
        }
        $devPage = '/' . trim($devUri, '/');
        $devPage = $devPage === '/' ? '/' : rtrim($devPage, '/');
        $devOverrides = [];
        foreach (\App\Services\DevOverrideStore::forPage($devPage) as $devEntry) {
            if (is_array($devEntry) && isset($devEntry['domPath'], $devEntry['type'])) {
                $devOverrides[] = ['domPath' => $devEntry['domPath'], 'type' => $devEntry['type']];
            }
        }
    ?>
    <div id="tgs-dev-config" hidden
        data-email="<?= e($devSession['email']) ?>"
        data-csrf="<?= e($devSession['csrf']) ?>"
        data-page="<?= e($devPage) ?>"
        data-base="<?= e($devBase) ?>"
        data-overrides="<?= e(json_encode($devOverrides, JSON_UNESCAPED_SLASHES) ?: '[]') ?>"></div>
    <link rel="stylesheet" href="<?= e(versioned_asset('css/dev-editor.css')) ?>">
    <script src="<?= e(versioned_asset('js/dev-editor.js')) ?>" defer></script>
    <?php endif; ?>
</body>
</html>
