<?php
$serviceNodes = [
    [
        'label' => 'Technologies',
        'description' => 'Applications web & ERP',
        'image' => 'img/editorial/technologies-480.webp',
        'url' => '/services/taysir-technologies',
        'class' => 'node-technologies',
        'position' => 'orbit-north',
        'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6 3 12l5 6m8-12 5 6-5 6M14 4l-4 16"/></svg>',
    ],
    [
        'label' => 'Studio',
        'description' => 'Image & production',
        'image' => 'img/editorial/studio-480.webp',
        'url' => '/services/taysir-studio',
        'class' => 'node-studio',
        'position' => 'orbit-east',
        'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="3"/><path d="M12 5v3M5.1 14.5l2.6-1.5M18.9 14.5l-2.6-1.5"/></svg>',
    ],
    [
        'label' => 'Académie',
        'description' => 'Formation pratique',
        'image' => 'img/editorial/academie-480.webp',
        'url' => '/services/taysir-academie',
        'class' => 'node-academie',
        'position' => 'orbit-south',
        'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-4 9 4-9 4-9-4Z"/><path d="M7 11.2v3.6c0 1.7 2.5 3.2 5 3.2s5-1.5 5-3.2v-3.6M21 9v5"/></svg>',
    ],
    [
        'label' => 'Orientation',
        'description' => 'Études & mobilité',
        'image' => 'img/editorial/orientation-480.webp',
        'url' => '/services/taysir-orientation-voyage',
        'class' => 'node-orientation',
        'position' => 'orbit-west',
        'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z"/></svg>',
    ],
];

$orbitalGroups = [
    ['class' => 'orbit-inner', 'nodes' => [$serviceNodes[0], $serviceNodes[2]]],
    ['class' => 'orbit-outer', 'nodes' => [$serviceNodes[1], $serviceNodes[3]]],
];
?>
<section class="hero hero-cinematic hero-universe" id="hero" data-hero>
    <div class="hero-backdrop" aria-hidden="true">
        <img class="hero-bg"
            src="<?= e(asset('img/editorial/dakar-littoral-hero-1600.webp')) ?>"
            srcset="<?= e(asset('img/editorial/dakar-littoral-hero-1600.webp')) ?> 1600w, <?= e(asset('img/editorial/dakar-littoral-hero-2200.webp')) ?> 2200w"
            sizes="100vw"
            width="1600" height="900"
            fetchpriority="high" decoding="async" alt="">
        <span class="hero-shade"></span>
        <span class="hero-vignette"></span>
        <span class="hero-aurora aurora-one"></span>
        <span class="hero-aurora aurora-two"></span>
        <span class="hero-route"></span>
    </div>

    <div class="container hero-layout hu-hero-layout">
        <div class="hero-copy hu-hero-copy">
            <span class="section-eyebrow hu-eyebrow"><?= e($hero['eyebrow'] ?? '') ?></span>
            <h1 class="hu-hero-title">
                <span class="hero-title-line hu-line-solid">Créer,</span>
                <span class="hero-title-line hu-line-outline">digitaliser,</span>
                <span class="hero-title-line hero-title-accent hu-line-accent" data-typewriter>former &amp; accompagner.</span>
            </h1>
            <div class="hu-hero-ctas">
                <?php if (!empty($hero['primary_cta'])): ?>
                    <a class="hu-btn hu-btn-primary magnetic" href="<?= e(url($hero['primary_cta']['url'] ?? '#contact')) ?>">
                        <?= e($hero['primary_cta']['label'] ?? 'Décrire mon projet') ?>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                <?php endif; ?>
                <?php if (!empty($hero['secondary_cta'])): ?>
                    <a class="hu-btn hu-btn-ghost magnetic" href="<?= e(url($hero['secondary_cta']['url'] ?? '#ecosysteme')) ?>">
                        <?= e($hero['secondary_cta']['label'] ?? 'Voir les services') ?>
                    </a>
                <?php endif; ?>
            </div>

        </div>

        <div class="hero-stage hero-planetary-system" role="group" aria-label="Système orbital des services Taysir">
            <div class="hero-orbit-map" aria-hidden="true">
                <span class="orbital-nebula"></span>
                <span class="star star-one"></span>
                <span class="star star-two"></span>
                <span class="star star-three"></span>
            </div>

            <div class="tgs-planet">
                <span class="planet-halo" aria-hidden="true"></span>
                <div class="planet-sphere">
                    <img class="planet-surface"
                        src="<?= e(asset('img/editorial/dakar-conseil.webp')) ?>"
                        srcset="<?= e(asset('img/editorial/dakar-conseil-640.webp')) ?> 640w, <?= e(asset('img/editorial/dakar-conseil.webp')) ?> 1200w"
                        sizes="(max-width: 720px) 180px, 280px"
                        width="1200" height="1200" fetchpriority="high" decoding="async"
                        alt="Quatre professionnels échangent autour d’un projet dans un bureau surplombant Dakar.">
                    <span class="planet-shade" aria-hidden="true"></span>
                </div>
            </div>

            <?php foreach ($orbitalGroups as $group): ?>
                <div class="service-orbit <?= e($group['class']) ?>">
                    <?php foreach ($group['nodes'] as $node): ?>
                        <a class="hero-service-node planet-moon <?= e($node['class']) ?> <?= e($node['position']) ?>" href="<?= e(url($node['url'])) ?>" aria-label="<?= e($node['label'] . ' — ' . $node['description']) ?>">
                            <img class="planet-bg" src="<?= e(asset($node['image'])) ?>" width="480" height="360" loading="eager" decoding="async" alt="" aria-hidden="true">
                            <span class="planet-icon" aria-hidden="true"><?= $node['icon'] ?></span>
                            <strong><?= e($node['label']) ?></strong>
                            <small class="orbit-description"><?= e($node['description']) ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

            <div class="hu-orbit-badge" aria-hidden="true">
                <svg viewBox="0 0 120 120">
                    <defs>
                        <path id="hu-badge-circle" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"></path>
                    </defs>
                    <text><textPath href="#hu-badge-circle">TAYSIR GROUP SERVICES ✦ DAKAR ✦ DEPUIS LE TERRAIN ✦ </textPath></text>
                </svg>
                <span class="hu-badge-center">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v14m-6-6 6 6 6-6"/></svg>
                </span>
            </div>
        </div>
    </div>

    <div class="hu-hero-note" aria-hidden="true">
        <span class="hu-hand">par ici, l’univers</span>
        <svg viewBox="0 0 60 44"><path d="M6 6c14 4 30 10 38 28m0 0-9-3m9 3 2-10" fill="none"/></svg>
    </div>

    <a class="scroll-indicator" href="#ecosysteme" aria-label="Faire défiler vers l’écosystème">
        <span></span>
    </a>
</section>
