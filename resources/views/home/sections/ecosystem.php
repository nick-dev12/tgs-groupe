<section class="section ecosystem-section" id="ecosysteme">
    <div class="container ecosystem-heading reveal" data-motion="up">
        <span class="section-eyebrow"><?= e($ecosystem['eyebrow'] ?? '') ?></span>
        <h2>
            <span>Cinq pôles</span>
            <em>connectés.</em>
        </h2>
        <p><?= e($ecosystem['lead'] ?? '') ?></p>
    </div>

    <div class="container ecosystem-constellation">
        <div class="ecosystem-rings" aria-hidden="true">
            <span></span>
            <span></span>
        </div>

        <div class="ecosystem-core-wrap">
            <figure class="ecosystem-core reveal" data-motion="scale">
            <?= $this->partial('partials/editorial-image', [
                'image' => ['ecosysteme', 'Dans un espace partagé, plusieurs professionnels travaillent sur des activités complémentaires.'],
                'class' => 'ecosystem-photo',
            ]) ?>
            <figcaption>
                <strong>Taysir Group Services</strong>
                <span>une vision commune, cinq expertises rapprochées</span>
            </figcaption>
            </figure>
        </div>

        <?php foreach (($ecosystem['items'] ?? []) as $index => $item): ?>
            <?php
            $directions = ['left', 'right', 'left', 'right', 'down'];
            $direction = $directions[$index] ?? 'up';
            ?>
            <article class="service-node service-node-<?= $index + 1 ?> reveal tilt-card"
                data-accent="<?= e($item['accent'] ?? 'blue') ?>"
                data-motion="<?= e($direction) ?>"
                style="--delay: <?= $index * 110 ?>ms">
                <div class="service-node-topline">
                    <span class="service-node-number"><?= e($item['number']) ?></span>
                    <span class="service-node-status"><?= e($item['status']) ?></span>
                </div>

                <div class="service-node-main">
                    <?php if (!empty($item['icon'])): ?>
                        <span class="service-node-icon">
                            <img src="<?= e(asset('img/editorial/' . $item['icon'] . '.webp')) ?>"
                                alt="" width="44" height="44" loading="lazy" decoding="async">
                        </span>
                    <?php endif; ?>
                    <div>
                        <h3><?= e($item['title']) ?></h3>
                        <strong><?= e($item['tagline']) ?></strong>
                    </div>
                </div>

                <p><?= e($item['description']) ?></p>

                <?php if (!empty($item['url'])): ?>
                    <?php $isExternalService = preg_match('#^https?://#i', $item['url']) === 1; ?>
                    <a class="card-link" href="<?= e($isExternalService ? $item['url'] : url($item['url'])) ?>"<?= $isExternalService ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                        Découvrir
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
                    </a>
                <?php else: ?>
                    <span class="card-link card-link-muted">Expertise interne</span>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>
