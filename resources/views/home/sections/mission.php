<section class="section mission-section hu-mission" id="vision">
    <span class="hu-section-number" aria-hidden="true">02</span>
    <div class="container mission-composition">
        <div class="mission-copy reveal" data-motion="left">
            <span class="section-eyebrow"><?= e($mission['eyebrow'] ?? '') ?></span>
            <h2 class="hu-section-title">
                <span class="hu-title-solid">Confiance, vision,</span>
                <span class="hu-title-script">exécution.</span>
            </h2>
            <p><?= e($mission['lead'] ?? '') ?></p>

            <div class="mission-pillars">
                <?php foreach (($mission['pillars'] ?? []) as $index => $pillar): ?>
                    <article class="pillar-card reveal" data-motion="down" style="--delay: <?= 120 + ($index * 100) ?>ms; --tilt: <?= ['-1.6deg', '1.4deg', '-1deg'][$index] ?? '0deg' ?>">
                        <span><?= sprintf('%02d', $index + 1) ?></span>
                        <div>
                            <h3><?= e($pillar['title']) ?></h3>
                            <p><?= e($pillar['description']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mission-collage">
            <span class="mission-outline-word" aria-hidden="true">confiance</span>
            <span class="mission-shape mission-shape-red" aria-hidden="true"></span>
            <span class="mission-shape mission-shape-blue" aria-hidden="true"></span>

            <figure class="mission-visual reveal" data-motion="right">
                <?= $this->partial('partials/editorial-image', [
                    'image' => ['vision', 'Deux personnes examinent ensemble le plan d’un projet.'],
                    'class' => 'mission-photo',
                ]) ?>
            </figure>

            <div class="mission-quote reveal" data-motion="down" style="--delay: 180ms">
                <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M18 10c-6 2-10 7-10 14v14h14V24h-8c0-4 2-7 7-9l-3-5Zm22 0c-6 2-10 7-10 14v14h14V24h-8c0-4 2-7 7-9l-3-5Z"/></svg>
                <blockquote><?= e($mission['quote'] ?? '') ?></blockquote>
            </div>
        </div>
    </div>
</section>
