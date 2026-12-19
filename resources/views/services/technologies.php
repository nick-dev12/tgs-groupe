<?php
$directions = ['left', 'right', 'down', 'left', 'right', 'down'];
?>
<div class="service-page tech-lab-page">
    <section class="tech-lab-hero">
        <div class="tech-lab-backdrop" aria-hidden="true">
            <span class="tech-lab-word">system</span>
            <span class="tech-lab-blob tech-lab-blob-one"></span>
            <span class="tech-lab-blob tech-lab-blob-two"></span>
            <span class="tech-lab-dotgrid"></span>
        </div>

        <div class="container tech-lab-layout">
            <div class="tech-lab-copy reveal" data-motion="left">
                <span class="v3-eyebrow tech-v3-eyebrow"><?= e($service['eyebrow'] ?? '') ?></span>
                <h1>
                    <?php foreach (($service['title_lines'] ?? []) as $index => $line): ?>
                        <?php if ($index === 0): ?>
                            <span class="v3-title-solid"><?= e($line) ?></span>
                        <?php elseif ($index === 1): ?>
                            <span class="v3-title-outline"><?= e($line) ?></span>
                        <?php else: ?>
                            <em><?= e($line) ?></em>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </h1>
                <p><?= e($service['lead'] ?? '') ?></p>
                <div class="service-actions">
                    <a class="button button-primary" href="<?= e(url('/#contact')) ?>">
                        <?= e($service['primary_cta'] ?? 'Parler au service') ?>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                    <a class="button button-ghost" href="#tech-produits"><?= e($service['secondary_cta'] ?? 'Explorer') ?></a>
                </div>
                <div class="tech-lab-stat-orbit" aria-label="Indicateurs du pôle">
                    <?php foreach (($service['stats'] ?? []) as $index => $stat): ?>
                        <div class="tech-lab-stat tech-lab-stat-<?= $index + 1 ?>">
                            <strong><?= e($stat['value']) ?></strong>
                            <span><?= e($stat['label']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="tech-lab-visual reveal" data-motion="right" style="--delay: 140ms">
                <div class="tech-lab-ring" aria-hidden="true"></div>
                <figure class="tech-lab-photo-card tech-float tilt-card" style="--tilt: -1.5deg">
                    <div class="tech-lab-photo-top"><span></span><span></span><span></span><strong>system.flow</strong></div>
                    <?= $this->partial('partials/editorial-image', [
                        'image' => $service['image'],
                        'loading' => 'eager',
                        'fetchpriority' => 'high',
                        'class' => 'tech-lab-photo',
                        'sizes' => '574px',
                    ]) ?>
                </figure>

                <div class="tech-lab-core-badge tech-float" aria-hidden="true">
                    <img src="<?= e(asset('img/editorial/' . $service['icon'] . '.webp')) ?>" alt="" width="48" height="48" loading="lazy" decoding="async">
                    <span>core</span>
                </div>

                <div class="tech-lab-flow-card tech-float" aria-hidden="true">
                    <span>flux synchronisé</span>
                    <strong>processus → interface → impact</strong>
                    <i></i>
                </div>

                <span class="tech-lab-arrow tech-lab-arrow-one" aria-hidden="true">↗</span>
                <span class="tech-lab-arrow tech-lab-arrow-two" aria-hidden="true">↘</span>

                <?php foreach (($service['floating'] ?? []) as $index => $chip): ?>
                    <span class="tech-lab-chip tech-lab-chip-<?= $index + 1 ?> tech-float"><?= e($chip) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="tech-product-showcase" id="tech-produits">
        <div class="tech-product-big-number" aria-hidden="true">01</div>
        <div class="container tech-product-head reveal" data-motion="up">
            <div>
                <span class="v3-eyebrow light">Produits nés du terrain</span>
                <h2><span>Le code devient</span><em>un outil métier.</em></h2>
            </div>
            <p>Les produits du groupe illustrent la même approche : partir d’un processus concret, puis construire une interface qui rend le suivi plus simple et plus fiable.</p>
        </div>

        <div class="container tech-product-collage">
            <?php foreach (($service['products'] ?? []) as $index => $product): ?>
                <article class="tech-product-slice tech-product-slice-<?= $index + 1 ?> tech-float reveal tilt-card" data-motion="<?= $index === 0 ? 'left' : 'right' ?>" style="--delay: <?= 100 + $index * 110 ?>ms">
                    <span class="tech-product-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <div class="tech-product-browserbar" aria-hidden="true"><span></span><span></span><span></span><strong><?= e($product['title']) ?></strong></div>
                    <?= $this->partial('partials/editorial-image', [
                        'image' => $product['image'],
                        'class' => 'tech-product-image',
                        'sizes' => '520px',
                        'loading' => 'eager',
                    ]) ?>
                    <div class="tech-product-text">
                        <h3><?= e($product['title']) ?></h3>
                        <p><?= e($product['description']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="tech-system-map">
        <div class="container tech-system-heading reveal" data-motion="left">
            <span class="v3-eyebrow tech-v3-eyebrow">Blueprint d’expertise</span>
            <h2><span>Six blocs,</span><em>un seul système.</em></h2>
            <p>Chaque compétence est pensée comme un module connecté au même objectif : rendre le travail plus lisible, plus mesurable et plus fiable.</p>
        </div>

        <div class="container tech-node-network">
            <?php foreach (($service['capabilities'] ?? []) as $index => $capability): ?>
                <article class="tech-network-node tech-network-node-<?= $index + 1 ?> tech-float reveal" data-motion="<?= e($directions[$index] ?? 'up') ?>" style="--delay: <?= ($index % 3) * 90 ?>ms">
                    <span class="tech-node-dot"><?= e($capability['number']) ?></span>
                    <h3><?= e($capability['title']) ?></h3>
                    <p><?= e($capability['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="tech-lab-pipeline">
        <div class="container tech-pipeline-wrap">
            <div class="tech-pipeline-intro reveal" data-motion="left">
                <span class="v3-eyebrow tech-v3-eyebrow">Pipeline de livraison</span>
                <h2><span>De l’idée</span><em>au support continu.</em></h2>
                <p>Le pôle avance par incréments visibles : chaque étape produit une décision, une interface ou un point de contrôle concret.</p>
                <figure class="tech-support-snapshot tech-float tilt-card" style="--tilt: -3deg">
                    <?= $this->partial('partials/editorial-image', [
                        'image' => ['technologies/tech-support-care', 'Deux spécialistes vérifient un flux de support sur ordinateur portable.'],
                        'class' => 'tech-support-image',
                        'sizes' => '320px',
                        'loading' => 'eager',
                    ]) ?>
                    <figcaption>support / maintenance</figcaption>
                </figure>
            </div>

            <div class="tech-pipeline-lanes">
                <?php foreach (($service['workflow'] ?? []) as $index => $step): ?>
                    <article class="tech-lane tech-lane-<?= $index + 1 ?> tech-float reveal" data-motion="<?= $index % 2 === 0 ? 'right' : 'down' ?>" style="--delay: <?= $index * 105 ?>ms">
                        <span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <div>
                            <h3><?= e($step['title']) ?></h3>
                            <p><?= e($step['description']) ?></p>
                        </div>
                        <b aria-hidden="true">→</b>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="service-cta tech-lab-cta reveal" data-motion="scale">
        <div class="container tech-lab-cta-inner">
            <div class="tech-cta-orb" aria-hidden="true"><img src="<?= e(asset('img/editorial/' . $service['icon'] . '.webp')) ?>" alt="" width="72" height="72" loading="lazy" decoding="async"></div>
            <div>
                <span class="v3-eyebrow light">Projet digital</span>
                <h2><?= e($service['cta_title'] ?? '') ?></h2>
                <p><?= e($service['cta_text'] ?? '') ?></p>
            </div>
            <a class="button button-primary" href="<?= e(url('/#contact')) ?>">
                <?= e($service['primary_cta'] ?? 'Parler au service') ?>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
    </section>
</div>
