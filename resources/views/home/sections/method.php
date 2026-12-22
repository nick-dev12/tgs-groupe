<section class="section method-section hu-method" id="methode">
    <span class="hu-section-number" aria-hidden="true">03</span>

    <div class="container method-heading reveal" data-motion="up">
        <span class="section-eyebrow"><?= e($method['eyebrow'] ?? '') ?></span>
        <h2 class="hu-section-title">
            <span class="hu-title-solid">Une trajectoire</span>
            <span class="hu-title-script">en quatre temps.</span>
        </h2>
        <span class="hu-hand-note hu-hand-note-inline" aria-hidden="true">
            <span class="hu-hand">étape par étape, sans turbulence</span>
        </span>
    </div>

    <div class="container hu-method-journey">
        <svg class="hu-method-path" viewBox="0 0 1200 300" preserveAspectRatio="none" aria-hidden="true">
            <path d="M60 150 C 200 60 300 240 450 160 S 700 60 840 170 S 1080 120 1145 150" fill="none"/>
        </svg>

        <?php foreach (($method['steps'] ?? []) as $index => $step): ?>
            <?php
            $directions = ['left', 'down', 'right', 'up'];
            $accents = ['blue', 'red', 'orange', 'blue-light'];
            $offsets = ['hu-step-high', 'hu-step-low', 'hu-step-high', 'hu-step-low'];
            $blobs = [
                '52% 48% 63% 37% / 45% 51% 49% 55%',
                '41% 59% 52% 48% / 56% 44% 58% 42%',
                '58% 42% 44% 56% / 48% 55% 45% 52%',
                '46% 54% 58% 42% / 52% 46% 54% 48%',
            ];
            ?>
            <article class="method-node hu-step <?= e($offsets[$index] ?? '') ?> reveal tilt-card"
                data-motion="<?= e($directions[$index] ?? 'up') ?>"
                data-accent="<?= e($accents[$index] ?? 'blue') ?>"
                style="--delay: <?= $index * 130 ?>ms">
                <div class="hu-step-photo-wrap">
                    <figure class="hu-step-photo" style="--blob: <?= e($blobs[$index] ?? $blobs[0]) ?>">
                        <?= $this->partial('partials/editorial-image', ['image' => $step['image'], 'class' => 'method-photo']) ?>
                    </figure>
                    <span class="hu-step-number" aria-hidden="true"><?= e($step['number']) ?></span>
                </div>
                <div class="hu-step-ticket">
                    <div class="hu-step-ticket-head">
                        <span>Étape <?= e($step['number']) ?></span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m0 0-5-5m5 5-5 5"/></svg>
                    </div>
                    <h3><?= e($step['title']) ?></h3>
                    <p><?= e($step['description']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
