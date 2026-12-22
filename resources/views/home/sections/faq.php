<section class="section faq-section hu-faq" id="faq">
    <span class="hu-section-number" aria-hidden="true">06</span>
    <div class="container faq-layout">
        <div class="faq-intro reveal" data-motion="left">
            <span class="section-eyebrow"><?= e($faq['eyebrow'] ?? '') ?></span>
            <h2 class="hu-section-title">
                <span class="hu-title-solid">Avant de</span>
                <span class="hu-title-script">démarrer.</span>
            </h2>
            <p>Des réponses directes pour comprendre comment nous travaillons et ce que vous pouvez attendre du premier échange.</p>

            <figure class="faq-visual reveal" data-motion="down" style="--delay: 140ms">
                <?= $this->partial('partials/editorial-image', [
                    'image' => ['faq', 'Une conseillère répond à un appel depuis son bureau.'],
                    'class' => 'faq-photo',
                ]) ?>
                <figcaption>
                    <strong>Réponse claire</strong>
                    <span>Un premier échange sans jargon</span>
                </figcaption>
            </figure>
        </div>

        <div class="faq-list">
            <?php foreach (($faq['items'] ?? []) as $index => $item): ?>
                <details class="faq-item faq-item-<?= $index + 1 ?> reveal" data-motion="right" style="--delay: <?= $index * 95 ?>ms" <?= $index === 0 ? 'open' : '' ?>>
                    <summary>
                        <span><?= e($item['question']) ?></span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    </summary>
                    <div>
                        <p><?= e($item['answer']) ?></p>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
