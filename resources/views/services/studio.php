<?php
$directions = ['left', 'right', 'down', 'left', 'right'];
$studioFrameImages = [
    'studio/studio-production-master',
    'studio/studio-event-coverage',
    'studio/studio-print-proof',
    'studio/studio-product-direction',
    'studio/studio-production-master',
];
?>
<div class="service-page studio-collage-page">
    <section class="studio-collage-hero">
        <div class="studio-collage-backdrop" aria-hidden="true">
            <span class="studio-big-word">studio</span>
            <span class="studio-shape studio-shape-one"></span>
            <span class="studio-shape studio-shape-two"></span>
            <span class="studio-registration studio-registration-one">+</span>
            <span class="studio-registration studio-registration-two">+</span>
        </div>

        <div class="container studio-collage-inner">
            <div class="studio-title-stack reveal" data-motion="left">
                <span class="v3-eyebrow studio-v3-eyebrow"><?= e($service['eyebrow'] ?? '') ?></span>
                <h1>
                    <?php foreach (($service['title_lines'] ?? []) as $index => $line): ?>
                        <?php if ($index === 0): ?>
                            <span><?= e($line) ?></span>
                        <?php elseif ($index === 1): ?>
                            <span class="studio-outline-line"><?= e($line) ?></span>
                        <?php else: ?>
                            <em><?= e($line) ?></em>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </h1>
            </div>

            <div class="studio-copy-note reveal" data-motion="up" style="--delay: 160ms">
                <p><?= e($service['lead'] ?? '') ?></p>
                <div class="service-actions">
                    <a class="button button-primary" href="<?= e(url('/#contact')) ?>">
                        <?= e($service['primary_cta'] ?? 'Parler au service') ?>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                    <a class="button button-ghost" href="#studio-contact-sheet"><?= e($service['secondary_cta'] ?? 'Explorer') ?></a>
                </div>
            </div>

            <div class="studio-visual-cluster reveal" data-motion="right" style="--delay: 120ms">
                <figure class="studio-organic-print studio-float tilt-card" style="--tilt: 2deg">
                    <?= $this->partial('partials/editorial-image', [
                        'image' => $service['image'],
                        'loading' => 'eager',
                        'fetchpriority' => 'high',
                        'class' => 'studio-organic-image',
                        'sizes' => '505px',
                    ]) ?>
                </figure>

                <figure class="studio-detail-polaroid studio-float tilt-card" style="--tilt: -5deg">
                    <?= $this->partial('partials/editorial-image', [
                        'image' => ['studio/studio-print-proof', 'Détail de contrôle d’épreuves imprimées et de matière en studio.'],
                        'class' => 'studio-detail-image',
                        'sizes' => '265px',
                        'loading' => 'eager',
                    ]) ?>
                    <figcaption>épreuve / matière</figcaption>
                </figure>

                <div class="studio-viewfinder-tag studio-float" aria-hidden="true">
                    <span>cadre 01</span>
                    <strong>lumière contrôlée</strong>
                </div>

                <span class="studio-round-arrow studio-float" aria-hidden="true">↗</span>

                <?php foreach (($service['floating'] ?? []) as $index => $chip): ?>
                    <span class="studio-chip studio-chip-<?= $index + 1 ?> studio-float"><?= e($chip) ?></span>
                <?php endforeach; ?>
            </div>

            <div class="studio-sticker-stats reveal" data-motion="down" style="--delay: 220ms">
                <?php foreach (($service['stats'] ?? []) as $index => $stat): ?>
                    <div class="studio-sticker studio-sticker-<?= $index + 1 ?> studio-float">
                        <strong><?= e($stat['value']) ?></strong>
                        <span><?= e($stat['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="studio-contact-sheet" id="studio-contact-sheet">
        <div class="container studio-sheet-head reveal" data-motion="up">
            <div>
                <span class="v3-eyebrow studio-v3-eyebrow">Contact sheet</span>
                <h2><span>Chaque production</span><em>a son cadre.</em></h2>
            </div>
            <p>Les services du studio sont organisés comme une planche de prises de vue : chaque cadre a une fonction, une intention et un niveau de finition.</p>
        </div>

        <div class="container studio-filmstrip">
            <?php foreach (($service['capabilities'] ?? []) as $index => $capability): ?>
                <article class="studio-frame studio-frame-<?= $index + 1 ?> studio-float reveal" data-motion="<?= e($directions[$index] ?? 'up') ?>" style="--delay: <?= $index * 80 ?>ms">
                    <div class="studio-frame-perforation" aria-hidden="true"><span></span><span></span><span></span></div>
                    <div class="studio-frame-thumb">
                        <?= $this->partial('partials/editorial-image', [
                            'image' => [$studioFrameImages[$index] ?? 'studio/studio-production-master', $capability['title']],
                            'class' => 'studio-frame-image studio-frame-pos-' . ($index + 1),
                        'sizes' => '220px',
                        'loading' => 'eager',
                        ]) ?>
                    </div>
                    <div class="studio-frame-caption">
                        <span><?= e($capability['number']) ?></span>
                        <h3><?= e($capability['title']) ?></h3>
                        <p><?= e($capability['description']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="studio-print-index">
        <div class="studio-index-word" aria-hidden="true">print</div>
        <div class="container studio-index-layout">
            <div class="studio-index-intro reveal" data-motion="left">
                <span class="v3-eyebrow light">Formats de production</span>
                <h2><span>De l’image</span><em>au support physique.</em></h2>
                <p>Le studio ne s’arrête pas à la capture : il compose une continuité entre l’image numérique, le récit de marque et l’objet imprimé.</p>
            </div>

            <div class="studio-format-collage">
                <?php foreach (($service['formats'] ?? []) as $index => $format): ?>
                    <article class="studio-format-ticket studio-format-ticket-<?= $index + 1 ?> studio-float reveal" data-motion="<?= $index % 2 === 0 ? 'right' : 'down' ?>" style="--delay: <?= $index * 105 ?>ms">
                        <span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <div>
                            <h3><?= e($format['title']) ?></h3>
                            <p><?= e($format['text']) ?></p>
                        </div>
                        <b aria-hidden="true">↗</b>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="studio-shotlist-board">
        <div class="container studio-shotlist-wrap">
            <div class="studio-shotlist-heading reveal" data-motion="left">
                <span class="v3-eyebrow light">Shot list validée</span>
                <h2><span>Quatre temps,</span><em>une production nette.</em></h2>
            </div>

            <div class="studio-shotlist-track">
                <?php foreach (($service['workflow'] ?? []) as $index => $step): ?>
                    <article class="studio-shot-card studio-shot-card-<?= $index + 1 ?> studio-float reveal" data-motion="<?= $index % 2 === 0 ? 'down' : 'right' ?>" style="--delay: <?= $index * 90 ?>ms">
                        <span class="studio-shot-check">✓</span>
                        <small>shot <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></small>
                        <h3><?= e($step['title']) ?></h3>
                        <p><?= e($step['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="service-cta studio-collage-cta reveal" data-motion="scale">
        <div class="container studio-collage-cta-inner">
            <figure class="studio-cta-photo" aria-hidden="true">
                <?= $this->partial('partials/editorial-image', [
                    'image' => ['studio/studio-print-proof', 'Détail de production imprimée contrôlée à la loupe.'],
                    'class' => 'studio-cta-image',
                        'sizes' => '184px',
                        'loading' => 'eager',
                ]) ?>
            </figure>
            <div>
                <span class="v3-eyebrow light">Production visuelle</span>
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
