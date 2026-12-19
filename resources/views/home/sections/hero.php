<?php
$serviceNodes = [
    [
        'number' => '01',
        'label' => 'Technologies',
        'kicker' => 'Digital · ERP',
        'url' => '/services/taysir-technologies',
        'class' => 'node-technologies',
    ],
    [
        'number' => '02',
        'label' => 'Studio',
        'kicker' => 'Image · production',
        'url' => '/services/taysir-studio',
        'class' => 'node-studio',
    ],
    [
        'number' => '03',
        'label' => 'Académie',
        'kicker' => 'Formation',
        'url' => '/services/taysir-academie',
        'class' => 'node-academie',
    ],
    [
        'number' => '04',
        'label' => 'Orientation',
        'kicker' => 'Études · mobilité',
        'url' => '/services/taysir-orientation-voyage',
        'class' => 'node-orientation',
    ],
];
?>
<section class="hero hero-cinematic" id="hero" data-hero>
    <div class="hero-backdrop" aria-hidden="true">
        <img class="hero-bg"
            src="<?= e(asset('img/editorial/dakar-littoral-hero-1600.webp')) ?>"
            srcset="<?= e(asset('img/editorial/dakar-littoral-720.webp')) ?> 720w, <?= e(asset('img/editorial/dakar-littoral-hero-1600.webp')) ?> 1600w, <?= e(asset('img/editorial/dakar-littoral-hero-2200.webp')) ?> 2200w"
            sizes="100vw"
            width="1600" height="900"
            fetchpriority="high" decoding="async" alt="">
        <span class="hero-shade"></span>
        <span class="hero-vignette"></span>
        <span class="hero-aurora aurora-one"></span>
        <span class="hero-aurora aurora-two"></span>
        <span class="hero-route"></span>
        <span class="hero-word">Taysir</span>
    </div>

    <div class="container hero-layout">
        <div class="hero-copy">
            <span class="section-eyebrow"><?= e($hero['eyebrow'] ?? '') ?></span>
            <h1>
                <span class="hero-title-line">Créer,</span>
                <span class="hero-title-line">digitaliser,</span>
                <span class="hero-title-line hero-title-accent">former &amp; accompagner.</span>
            </h1>
            <p class="hero-lead"><?= e($hero['lead'] ?? '') ?></p>

            <div class="hero-actions">
                <a class="button button-primary magnetic" href="<?= e($hero['primary_cta']['url'] ?? '#contact') ?>">
                    <?= e($hero['primary_cta']['label'] ?? 'Démarrer') ?>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
                <a class="button button-ghost" href="<?= e($hero['secondary_cta']['url'] ?? '#ecosysteme') ?>">
                    <?= e($hero['secondary_cta']['label'] ?? 'Explorer') ?>
                </a>
            </div>

            <div class="hero-proof" aria-label="Repères de l’écosystème Taysir">
                <div>
                    <strong><?= e($hero['network_count'] ?? '04') ?></strong>
                    <span><?= e($hero['network_label'] ?? 'services opérationnels') ?></span>
                </div>
                <?php foreach (($hero['stats'] ?? []) as $stat): ?>
                    <div>
                        <strong><?= e(is_numeric($stat['value']) && (int) $stat['value'] < 10 ? str_pad((string) $stat['value'], 2, '0', STR_PAD_LEFT) : $stat['value']) ?></strong>
                        <span><?= e($stat['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="hero-stage" data-parallax role="group" aria-label="Univers des services Taysir">
            <div class="hero-orbit-map" aria-hidden="true">
                <span class="orbit-ring ring-one"></span>
                <span class="orbit-ring ring-two"></span>
                <span class="orbit-dot dot-one"></span>
                <span class="orbit-dot dot-two"></span>
                <span class="orbit-dot dot-three"></span>
            </div>

            <div class="hero-portal" data-float="slow">
                <img class="hero-portal-photo"
                    src="<?= e(asset('img/editorial/dakar-conseil.webp')) ?>"
                    srcset="<?= e(asset('img/editorial/dakar-conseil-640.webp')) ?> 640w, <?= e(asset('img/editorial/dakar-conseil.webp')) ?> 1200w"
                    sizes="(max-width: 720px) calc(100vw - 44px), (max-width: 1080px) min(520px, calc(100vw - 48px)), 410px"
                    width="1200" height="1200" fetchpriority="high" decoding="async"
                    alt="Quatre professionnels échangent autour d’un projet dans un bureau surplombant Dakar.">
                <div class="hero-portal-caption">
                    <span>Dakar · hub Taysir</span>
                    <strong>Conseil, création et accompagnement</strong>
                </div>
            </div>

            <?php foreach ($serviceNodes as $node): ?>
                <a class="hero-service-node <?= e($node['class']) ?>" href="<?= e(url($node['url'])) ?>" data-float="<?= $node['number'] === '02' || $node['number'] === '04' ? 'fast' : 'slow' ?>">
                    <span><?= e($node['number']) ?></span>
                    <strong><?= e($node['label']) ?></strong>
                    <small><?= e($node['kicker']) ?></small>
                </a>
            <?php endforeach; ?>

            <figure class="hero-commerce-card" data-float="fast">
                <img src="<?= e(asset('img/editorial/marketplace.webp')) ?>"
                    srcset="<?= e(asset('img/editorial/marketplace-480.webp')) ?> 480w, <?= e(asset('img/editorial/marketplace.webp')) ?> 820w"
                    sizes="(max-width: 720px) 190px, 220px" width="820" height="615" loading="eager" decoding="async" alt="Préparation de produits pour une vente en ligne.">
                <figcaption>
                    <span>Marketplace Etaysir</span>
                    <strong>Commerce connecté</strong>
                </figcaption>
            </figure>
        </div>
    </div>

    <a class="scroll-indicator" href="#ecosysteme" aria-label="Faire défiler vers l’écosystème">
        <span></span>
    </a>
</section>
