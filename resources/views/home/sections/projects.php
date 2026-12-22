<section class="section projects-section hu-projects" id="projets">
    <span class="hu-section-number" aria-hidden="true">04</span>
    <div class="container projects-heading reveal" data-motion="up">
        <span class="section-eyebrow"><?= e($projects['eyebrow'] ?? '') ?></span>
        <h2 class="hu-section-title">
            <span class="hu-title-solid">Solutions</span>
            <span class="hu-title-script">nées du terrain.</span>
        </h2>
        <p><?= e($projects['lead'] ?? '') ?></p>
    </div>

    <div class="container projects-collage">
        <span class="projects-outline-word" aria-hidden="true">produits</span>

        <?php foreach (($projects['items'] ?? []) as $index => $project): ?>
            <?php $directions = ['left', 'scale', 'right']; ?>
            <article class="project-card project-card-<?= $index + 1 ?> reveal tilt-card"
                data-tone="<?= e($project['tone'] ?? 'aurora') ?>"
                data-motion="<?= e($directions[$index] ?? 'up') ?>"
                style="--delay: <?= $index * 120 ?>ms">
                <?php if (!empty($project['image'])): ?>
                    <figure class="project-media">
                        <?= $this->partial('partials/editorial-image', ['image' => $project['image'], 'class' => 'project-photo']) ?>
                        <span class="project-category"><?= e($project['category']) ?></span>
                    </figure>
                <?php endif; ?>

                <span class="project-monogram" aria-hidden="true"><?= e($project['monogram'] ?? mb_substr($project['title'], 0, 1)) ?></span>

                <div class="project-content">
                    <h3><?= e($project['title']) ?></h3>
                    <p><?= e($project['description']) ?></p>
                    <?php if (!empty($project['url'])): ?>
                        <a class="card-link" href="<?= e($project['url']) ?>" target="_blank" rel="noopener noreferrer">
                            Voir la plateforme
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
                        </a>
                    <?php else: ?>
                        <span class="card-link card-link-muted">Étude de cas à venir</span>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
