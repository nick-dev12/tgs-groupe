<section class="section proof-section hu-proof" id="confiance">
    <span class="hu-section-number" aria-hidden="true">05</span>
    <div class="container proof-heading reveal" data-motion="up">
        <span class="section-eyebrow"><?= e($proof['eyebrow'] ?? '') ?></span>
        <h2 class="hu-section-title">
            <span class="hu-title-solid">Ils nous font</span>
            <span class="hu-title-script">confiance.</span>
        </h2>
    </div>

    <div class="container proof-composition">
        <figure class="proof-photo-card reveal" data-motion="left">
            <?= $this->partial('partials/editorial-image', [
                'image' => ['partenariat', 'Des professionnels se réunissent autour d’une table de travail.'],
                'class' => 'proof-photo',
            ]) ?>
            <figcaption>
                <strong>Partenariats durables</strong>
                <span>collaborations, plateformes et accompagnement</span>
            </figcaption>
        </figure>

        <div class="testimonial-stage reveal" data-motion="scale" style="--delay: 120ms">
            <span class="testimonial-quote-mark" aria-hidden="true">“</span>
            <div class="testimonial-slider" data-slider>
                <?php foreach (($proof['testimonials'] ?? []) as $index => $testimonial): ?>
                    <figure class="testimonial-slide<?= $index === 0 ? ' is-active' : '' ?>" data-slide aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>">
                        <blockquote>“<?= e($testimonial['quote']) ?>”</blockquote>
                        <figcaption>
                            <span><?= e(mb_substr($testimonial['name'], 0, 1)) ?></span>
                            <div>
                                <strong><?= e($testimonial['name']) ?></strong>
                                <small><?= e($testimonial['role']) ?></small>
                            </div>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
            <div class="slider-controls">
                <button type="button" data-slider-prev aria-label="Témoignage précédent">←</button>
                <button type="button" data-slider-next aria-label="Témoignage suivant">→</button>
            </div>
        </div>

        <div class="partner-cloud" aria-label="Partenaires et références">
            <?php foreach (($proof['partners'] ?? []) as $index => $partner): ?>
                <span class="partner-chip partner-chip-<?= $index + 1 ?> reveal" data-motion="right" style="--delay: <?= 160 + ($index * 80) ?>ms">
                    <i></i><?= e($partner) ?>
                </span>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="partner-marquee reveal" data-motion="down" aria-hidden="true">
        <div class="partner-track">
            <?php for ($loop = 0; $loop < 2; $loop++): ?>
                <?php foreach (($proof['partners'] ?? []) as $partner): ?>
                    <span><?= e($partner) ?></span>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>
</section>
