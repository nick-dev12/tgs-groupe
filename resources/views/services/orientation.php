<?php
$directions = ['left', 'down', 'right', 'left', 'down', 'right'];
$primaryUrl = trim((string) ($service['external_url'] ?? '')) !== '' ? (string) $service['external_url'] : url('/#contact');
?>
<div class="service-page orientation-atlas-page">
    <section class="orientation-atlas-hero">
        <div class="orientation-atlas-backdrop" aria-hidden="true">
            <span class="orientation-big-word">départ</span>
            <span class="orientation-skyshape"></span>
            <span class="orientation-flightline"></span>
            <span class="atlas-compass">✦</span>
        </div>

        <div class="container orientation-atlas-inner">
            <div class="orientation-title-poster reveal" data-motion="left">
                <span class="v3-eyebrow orientation-v3-eyebrow"><?= e($service['eyebrow'] ?? '') ?></span>
                <h1>
                    <?php foreach (($service['title_lines'] ?? []) as $index => $line): ?>
                        <?php if ($index === 0): ?>
                            <span><?= e($line) ?></span>
                        <?php elseif ($index === 1): ?>
                            <span class="orientation-outline-line"><?= e($line) ?></span>
                        <?php else: ?>
                            <em><?= e($line) ?></em>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </h1>
            </div>

            <div class="orientation-boarding-panel reveal" data-motion="up" style="--delay: 160ms">
                <div class="orientation-panel-main">
                    <span class="orientation-panel-label">carte d’embarquement projet</span>
                    <p><?= e($service['lead'] ?? '') ?></p>
                    <div class="service-actions">
                        <a class="button button-primary" href="<?= e($primaryUrl) ?>">
                            <?= e($service['primary_cta'] ?? 'Parler au service') ?>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                        <a class="button button-ghost" href="#orientation-route"><?= e($service['secondary_cta'] ?? 'Explorer') ?></a>
                    </div>
                </div>
                <div class="orientation-panel-stats" aria-label="Indicateurs du service">
                    <?php foreach (($service['stats'] ?? []) as $index => $stat): ?>
                        <div>
                            <strong><?= e($stat['value']) ?></strong>
                            <span><?= e($stat['label']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="orientation-visual-atlas reveal" data-motion="right" style="--delay: 120ms">
                <figure class="orientation-main-photo orient-float tilt-card" style="--tilt: 2deg">
                    <?= $this->partial('partials/editorial-image', [
                        'image' => $service['image'],
                        'loading' => 'eager',
                        'fetchpriority' => 'high',
                        'class' => 'orientation-main-image',
                        'sizes' => '470px',
                    ]) ?>
                </figure>

                <figure class="orientation-dakar-polaroid orient-float tilt-card" style="--tilt: -5deg">
                    <?= $this->partial('partials/editorial-image', [
                        'image' => ['orientation/orientation-airport-departure', 'Une voyageuse avance vers la zone d’embarquement avec sa valise.'],
                        'class' => 'orientation-dakar-image',
                        'sizes' => '255px',
                        'loading' => 'eager',
                    ]) ?>
                    <figcaption>dakar → destination</figcaption>
                </figure>

                <div class="orientation-passport-stamp orient-float" aria-hidden="true">
                    <img src="<?= e(asset('img/editorial/' . $service['icon'] . '.webp')) ?>" alt="" width="42" height="42" loading="lazy" decoding="async">
                    <span>dossier<br>en suivi</span>
                </div>

                <span class="orientation-plane-badge orient-float" aria-hidden="true">↗</span>

                <?php foreach (($service['floating'] ?? []) as $index => $chip): ?>
                    <span class="atlas-chip atlas-chip-<?= $index + 1 ?> orient-float"><?= e($chip) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="orientation-route-v3" id="orientation-route">
        <div class="container orientation-route-head reveal" data-motion="up">
            <div>
                <span class="v3-eyebrow orientation-v3-eyebrow">Route de mobilité</span>
                <h2><span>Le parcours</span><em>devient visible.</em></h2>
            </div>
            <p>Chaque dossier avance par checkpoints : comprendre, choisir, sécuriser, puis préparer le départ sans perdre le fil.</p>
        </div>

        <div class="container atlas-checkpoint-map">
            <?php foreach (($service['workflow'] ?? []) as $index => $step): ?>
                <article class="atlas-checkpoint atlas-checkpoint-<?= $index + 1 ?> orient-float reveal" data-motion="<?= $index % 2 === 0 ? 'down' : 'up' ?>" style="--delay: <?= $index * 105 ?>ms">
                    <span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <h3><?= e($step['title']) ?></h3>
                    <p><?= e($step['description']) ?></p>
                </article>
            <?php endforeach; ?>
            <figure class="atlas-arrival-photo orient-float reveal" data-motion="scale" style="--delay: 420ms">
                <?= $this->partial('partials/editorial-image', [
                    'image' => ['orientation/orientation-campus-arrival', 'Une étudiante consulte son dossier devant un campus après son arrivée.'],
                    'class' => 'atlas-arrival-image',
                    'sizes' => '240px',
                        'loading' => 'eager',
                ]) ?>
                <figcaption>arrivée / installation</figcaption>
            </figure>
        </div>
    </section>

    <section class="orientation-dossier-board">
        <div class="orientation-dossier-word" aria-hidden="true">visa</div>
        <div class="container orientation-dossier-head reveal" data-motion="left">
            <span class="v3-eyebrow light">Dossier accompagné</span>
            <h2><span>Chaque pièce</span><em>a sa place.</em></h2>
            <p>Le service transforme une démarche complexe en ensemble de documents, décisions et validations lisibles.</p>
            <figure class="atlas-dossier-photo orient-float">
                <?= $this->partial('partials/editorial-image', [
                    'image' => ['orientation/orientation-visa-dossier', 'Un passeport, un calendrier et des documents de mobilité sont vérifiés avant le dépôt du dossier.'],
                    'class' => 'atlas-dossier-image',
                    'sizes' => '300px',
                        'loading' => 'eager',
                ]) ?>
                <figcaption>dossier / visa</figcaption>
            </figure>
        </div>

        <div class="container atlas-document-collage">
            <?php foreach (($service['capabilities'] ?? []) as $index => $capability): ?>
                <article class="atlas-document atlas-document-<?= $index + 1 ?> orient-float reveal" data-motion="<?= e($directions[$index] ?? 'up') ?>" style="--delay: <?= ($index % 3) * 90 ?>ms">
                    <span class="atlas-doc-number"><?= e($capability['number']) ?></span>
                    <h3><?= e($capability['title']) ?></h3>
                    <p><?= e($capability['description']) ?></p>
                    <b>validé</b>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="container atlas-destination-ribbon reveal" data-motion="scale">
            <span>Destinations accompagnées</span>
            <?php foreach (($service['destinations'] ?? []) as $index => $destination): ?>
                <b class="atlas-destination atlas-destination-<?= $index + 1 ?> orient-float"><?= e($destination) ?></b>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="service-cta orientation-departure-cta reveal" data-motion="scale">
        <div class="container orientation-departure-inner">
            <div class="orientation-departure-gate" aria-hidden="true">
                <span>gate</span>
                <strong>TGS</strong>
                <i>↗</i>
            </div>
            <div>
                <span class="v3-eyebrow light">Projet de mobilité</span>
                <h2><?= e($service['cta_title'] ?? '') ?></h2>
                <p><?= e($service['cta_text'] ?? '') ?></p>
            </div>
            <a class="button button-primary" href="<?= e($primaryUrl) ?>">
                <?= e($service['primary_cta'] ?? 'Parler au service') ?>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
    </section>
</div>
