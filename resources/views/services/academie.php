<?php
$directions = ['left', 'down', 'right', 'left', 'down', 'right'];
$academieFormatImages = [
    ['academie/academie-workshop-circle', 'Un formateur accompagne un groupe d’apprenants autour d’un ordinateur en atelier présentiel.'],
    ['academie/academie-online-class', 'Une apprenante suit une formation en ligne avec un formateur visible à l’écran.'],
    ['academie/academie-hands-on', 'Un formateur guide une apprenante pendant un exercice pratique sur ordinateur.'],
    ['academie/academie-certification', 'Un formateur remet un certificat de formation à une apprenante.'],
];
?>
<div class="service-page academie-playground-page">
    <section class="academie-playground-hero">
        <div class="academie-hero-backdrop" aria-hidden="true">
            <span class="academie-big-word">learn</span>
            <span class="academie-sunshape"></span>
            <span class="academie-blob academie-blob-one"></span>
            <span class="academie-blob academie-blob-two"></span>
        </div>

        <div class="container academie-hero-inner">
            <div class="academie-title-center reveal" data-motion="up">
                <span class="v3-eyebrow academie-v3-eyebrow"><?= e($service['eyebrow'] ?? '') ?></span>
                <h1>
                    <?php foreach (($service['title_lines'] ?? []) as $index => $line): ?>
                        <?php if ($index === 0): ?>
                            <span><?= e($line) ?></span>
                        <?php elseif ($index === 1): ?>
                            <span class="academie-outline-line"><?= e($line) ?></span>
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
                    <a class="button button-ghost" href="#academie-curriculum"><?= e($service['secondary_cta'] ?? 'Explorer') ?></a>
                </div>
            </div>

            <div class="academie-learning-collage reveal" data-motion="scale" style="--delay: 140ms">
                <figure class="academie-class-photo acad-float tilt-card" style="--tilt: 1.5deg">
                    <?= $this->partial('partials/editorial-image', [
                        'image' => $service['image'],
                        'loading' => 'eager',
                        'fetchpriority' => 'high',
                        'class' => 'academie-class-image',
                        'sizes' => '430px',
                    ]) ?>
                </figure>

                <div class="academie-module-note acad-float" aria-hidden="true">
                    <span>module pratique</span>
                    <strong>atelier + cas réel</strong>
                    <div><i></i><b>72%</b></div>
                </div>

                <div class="academie-level-seal acad-float" aria-hidden="true">
                    <img src="<?= e(asset('img/editorial/' . $service['icon'] . '.webp')) ?>" alt="" width="44" height="44" loading="lazy" decoding="async">
                    <span>niveau<br>en progression</span>
                </div>

                <?php foreach (($service['floating'] ?? []) as $index => $chip): ?>
                    <span class="academie-chip academie-chip-<?= $index + 1 ?> acad-float"><?= e($chip) ?></span>
                <?php endforeach; ?>

                <div class="academie-mini-stats">
                    <?php foreach (($service['stats'] ?? []) as $index => $stat): ?>
                        <div class="academie-mini-stat academie-mini-stat-<?= $index + 1 ?> acad-float">
                            <strong><?= e($stat['value']) ?></strong>
                            <span><?= e($stat['label']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="academie-curriculum" id="academie-curriculum">
        <div class="container academie-curriculum-head reveal" data-motion="left">
            <span class="v3-eyebrow academie-v3-eyebrow">Carte des compétences</span>
            <h2><span>Un parcours</span><em>qui avance par paliers.</em></h2>
            <p>Les compétences ne sont pas empilées : elles se débloquent, se relient et se consolident dans une progression visible.</p>
        </div>

        <div class="container academie-skill-path">
            <?php foreach (($service['capabilities'] ?? []) as $index => $capability): ?>
                <article class="academie-skill-bubble academie-skill-bubble-<?= $index + 1 ?> acad-float reveal" data-motion="<?= e($directions[$index] ?? 'up') ?>" style="--delay: <?= ($index % 3) * 90 ?>ms">
                    <span><?= e($capability['number']) ?></span>
                    <h3><?= e($capability['title']) ?></h3>
                    <p><?= e($capability['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="academie-rhythm-selector">
        <div class="container academie-rhythm-head reveal" data-motion="up">
            <div>
                <span class="v3-eyebrow light">Formats d’apprentissage</span>
                <h2><span>Choisissez</span><em>le bon rythme.</em></h2>
            </div>
            <p>Quatre formats, quatre intensités. Le parcours s’adapte au niveau, au calendrier et à la manière dont l’équipe apprend le mieux.</p>
        </div>

        <div class="container academie-format-lanes">
            <?php foreach (($service['formats'] ?? []) as $index => $format): ?>
                <article class="academie-format-lane academie-format-lane-<?= $index + 1 ?> acad-float reveal" data-motion="<?= $index % 2 === 0 ? 'down' : 'up' ?>" style="--delay: <?= $index * 95 ?>ms">
                    <figure class="academie-format-thumb">
                        <?= $this->partial('partials/editorial-image', [
                            'image' => $academieFormatImages[$index] ?? ['academie/academie-workshop-circle', 'Atelier de formation Taysir Académie.'],
                            'class' => 'academie-format-image',
                            'sizes' => '120px',
                        'loading' => 'eager',
                        ]) ?>
                    </figure>
                    <span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <h3><?= e($format['title']) ?></h3>
                    <p><?= e($format['text']) ?></p>
                    <b aria-hidden="true">↗</b>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="academie-progress-stairs">
        <div class="academie-stairs-word" aria-hidden="true">progress</div>
        <div class="container academie-stairs-layout">
            <div class="academie-stairs-intro reveal" data-motion="left">
                <span class="v3-eyebrow academie-v3-eyebrow">Progression accompagnée</span>
                <h2><span>Quatre jalons,</span><em>une montée claire.</em></h2>
                <p>Chaque étape produit un avant/après concret : diagnostic, parcours, pratique, puis consolidation dans le travail réel.</p>
            </div>

            <div class="academie-staircase">
                <?php foreach (($service['workflow'] ?? []) as $index => $step): ?>
                    <article class="academie-step academie-step-<?= $index + 1 ?> acad-float reveal" data-motion="<?= $index % 2 === 0 ? 'right' : 'down' ?>" style="--delay: <?= $index * 100 ?>ms">
                        <span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <h3><?= e($step['title']) ?></h3>
                        <p><?= e($step['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="service-cta academie-certificate-cta reveal" data-motion="scale">
        <div class="container academie-certificate-inner">
            <div class="academie-certificate-seal" aria-hidden="true">
                <img src="<?= e(asset('img/editorial/' . $service['icon'] . '.webp')) ?>" alt="" width="64" height="64" loading="lazy" decoding="async">
                <span>validé</span>
            </div>
            <div>
                <span class="v3-eyebrow light">Parcours de formation</span>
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
