<section class="hero" id="hero" data-hero>
    <div class="hero-backdrop" aria-hidden="true">
        <span class="hero-word">Taysir</span>
        <span class="glow glow-one"></span>
        <span class="glow glow-two"></span>
        <span class="hero-gridlines"></span>
        <span class="hero-shape hero-shape-red"></span>
        <span class="hero-shape hero-shape-blue"></span>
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
        </div>

        <div class="hero-stage" data-parallax>
            <div class="hero-orbit" aria-hidden="true"></div>

            <div class="hero-image-shell">
                <img class="hero-photo"
                    src="<?= e(asset('img/editorial/dakar-conseil.webp')) ?>"
                    srcset="<?= e(asset('img/editorial/dakar-conseil-640.webp')) ?> 640w, <?= e(asset('img/editorial/dakar-conseil.webp')) ?> 1200w"
                    sizes="(max-width: 720px) calc(100vw - 28px), (max-width: 1080px) min(760px, calc(100vw - 40px)), 590px"
                    width="1200" height="1200" fetchpriority="high" decoding="async"
                    alt="Quatre professionnels échangent autour d’un projet dans un bureau surplombant Dakar.">
            </div>

            <div class="hero-network-card" data-float="slow">
                <span class="hero-network-count"><?= e($hero['network_count'] ?? '04') ?></span>
                <div>
                    <strong><?= e($hero['network_label'] ?? 'services opérationnels') ?></strong>
                    <div class="hero-network-icons" aria-label="Les quatre services opérationnels Taysir">
                        <?php foreach (($hero['service_chips'] ?? []) as $chip): ?>
                            <span title="<?= e($chip['label']) ?>">
                                <b><?= e($chip['label']) ?></b>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <figure class="hero-mini-card hero-mini-commerce" data-float="fast">
                <img src="<?= e(asset('img/editorial/marketplace.webp')) ?>"
                    srcset="<?= e(asset('img/editorial/marketplace-480.webp')) ?> 480w, <?= e(asset('img/editorial/marketplace.webp')) ?> 820w"
                    sizes="210px" width="820" height="615" loading="eager" decoding="async" alt="Préparation de produits pour une vente en ligne.">
                <figcaption>
                    <span>Marketplace Etaysir</span>
                    <strong>Commerce connecté</strong>
                </figcaption>
            </figure>

            <?php foreach (($hero['stats'] ?? []) as $index => $stat): ?>
                <div class="hero-stat hero-stat-<?= $index === 0 ? 'year' : 'products' ?>" data-float="<?= $index === 0 ? 'slow' : 'fast' ?>">
                    <strong><?= e(is_numeric($stat['value']) && (int) $stat['value'] < 10 ? str_pad((string) $stat['value'], 2, '0', STR_PAD_LEFT) : $stat['value']) ?></strong>
                    <span><?= e($stat['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <a class="scroll-indicator" href="#ecosysteme" aria-label="Faire défiler vers l’écosystème">
        <span></span>
    </a>
</section>
