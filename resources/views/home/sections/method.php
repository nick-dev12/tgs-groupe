<section class="section method-section" id="methode">
    <div class="container method-heading reveal" data-motion="up">
        <span class="section-eyebrow"><?= e($method['eyebrow'] ?? '') ?></span>
        <h2>
            <span>Une trajectoire</span>
            <em>en quatre temps.</em>
        </h2>
    </div>

    <div class="container method-journey">
        <svg class="method-path" viewBox="0 0 1200 520" preserveAspectRatio="none" aria-hidden="true">
            <path d="M70 126 C 205 36 318 260 468 218 S 702 42 838 142 S 1044 332 1138 248" />
            <circle cx="70" cy="126" r="7" />
            <circle cx="468" cy="218" r="7" />
            <circle cx="838" cy="142" r="7" />
            <circle cx="1138" cy="248" r="7" />
        </svg>

        <?php foreach (($method['steps'] ?? []) as $index => $step): ?>
            <?php
            $directions = ['left', 'down', 'right', 'up'];
            $accents = ['blue', 'red', 'orange', 'blue-light'];
            ?>
            <article class="method-node method-node-<?= $index + 1 ?> reveal tilt-card"
                data-motion="<?= e($directions[$index] ?? 'up') ?>"
                data-accent="<?= e($accents[$index] ?? 'blue') ?>"
                style="--delay: <?= $index * 120 ?>ms">
                <span class="method-node-index"><?= e($step['number']) ?></span>
                <div class="method-node-content">
                    <span>Étape <?= e($step['number']) ?></span>
                    <h3><?= e($step['title']) ?></h3>
                    <p><?= e($step['description']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
