<section class="section ecosystem-section hu-ecosystem" id="ecosysteme">

    <div class="container ecosystem-heading reveal" data-motion="up">
        <span class="section-eyebrow"><?= e($ecosystem['eyebrow'] ?? '') ?></span>
        <h2 class="hu-section-title">
            <span class="hu-title-solid">Cinq pôles</span>
            <span class="hu-title-script">connectés.</span>
        </h2>
        <p><?= e($ecosystem['lead'] ?? '') ?></p>
    </div>

    <div class="container hu-system">
        <div class="hu-system-core reveal" data-motion="left">
            <div class="hu-core-visual">
                <span class="hu-core-ring" aria-hidden="true"></span>
                <span class="hu-core-ring hu-core-ring-two" aria-hidden="true"></span>
                <figure class="hu-core-photo">
                    <?= $this->partial('partials/editorial-image', [
                        'image' => ['ecosysteme', 'Dans un espace partagé, plusieurs professionnels travaillent sur des activités complémentaires.'],
                        'class' => 'ecosystem-photo',
                    ]) ?>
                </figure>
                <span class="hu-core-sticker" aria-hidden="true">
                    <strong>TGS</strong>
                    <span>vision commune</span>
                </span>
            </div>
            <div class="hu-core-caption">
                <strong>Taysir Group Services</strong>
                <span>une vision commune, cinq expertises rapprochées</span>
            </div>
            <div class="hu-hand-note" aria-hidden="true">
                <span class="hu-hand">un seul réseau, cinq terrains de jeu</span>
                <svg viewBox="0 0 70 40"><path d="M64 4C46 10 26 16 12 32m0 0-4-9m4 9 9-2" fill="none"/></svg>
            </div>
        </div>

        <div class="hu-system-cards">
            <svg class="hu-cards-thread" viewBox="0 0 60 900" preserveAspectRatio="none" aria-hidden="true">
                <path d="M30 0 C 55 130 5 260 30 390 S 55 640 30 770 S 40 860 30 900" fill="none"/>
            </svg>

            <?php foreach (($ecosystem['items'] ?? []) as $index => $item): ?>
                <?php
                $directions = ['right', 'left', 'right', 'left', 'up'];
                $direction = $directions[$index] ?? 'up';
                $tilts = ['-1.8deg', '1.6deg', '-1.2deg', '2deg', '-1.4deg'];
                ?>
                <article class="service-node hu-pole-card hu-pole-<?= $index + 1 ?> reveal tilt-card"
                    data-accent="<?= e($item['accent'] ?? 'blue') ?>"
                    data-motion="<?= e($direction) ?>"
                    style="--delay: <?= $index * 110 ?>ms; --tilt: <?= $tilts[$index] ?? '0deg' ?>">
                    <span class="hu-pole-status"><?= e($item['status']) ?></span>

                    <figure class="hu-pole-photo" aria-hidden="false">
                        <?= $this->partial('partials/editorial-image', ['image' => $item['image'], 'class' => 'hu-pole-img']) ?>
                        <?php if (!empty($item['icon'])): ?>
                            <span class="hu-pole-icon">
                                <img src="<?= e(asset('img/editorial/' . $item['icon'] . '.webp')) ?>"
                                    alt="" width="44" height="44" loading="lazy" decoding="async">
                            </span>
                        <?php endif; ?>
                    </figure>

                    <div class="hu-pole-body">
                        <div class="hu-pole-titles">
                            <h3><?= e($item['title']) ?></h3>
                            <strong><?= e($item['tagline']) ?></strong>
                        </div>

                        <p><?= e($item['description']) ?></p>

                        <?php if (!empty($item['url'])): ?>
                            <?php $isExternalService = preg_match('#^https?://#i', $item['url']) === 1; ?>
                            <a class="card-link hu-pole-link" href="<?= e($isExternalService ? $item['url'] : url($item['url'])) ?>"<?= $isExternalService ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                                Découvrir le pôle
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
                            </a>
                        <?php else: ?>
                            <span class="card-link card-link-muted">Expertise interne</span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
