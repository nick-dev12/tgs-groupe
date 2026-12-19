<?php
$contact = $site->contact();
$footer = $site->footer();
$network = [
    ['label' => 'Marketplace Etaysir', 'url' => 'https://www.etaysir.com/'],
];
?>
<footer class="site-footer">
    <div class="footer-grid container">
        <div class="footer-brand">
            <a class="brand" href="<?= e(url('/')) ?>" aria-label="Retour à l’accueil Taysir Group Services">
                <img class="brand-logo" src="<?= e(asset('img/taysir-logo.png')) ?>" alt="Taysir Group Services" width="164" height="79">
            </a>
            <p><?= e($footer['baseline'] ?? '') ?></p>
        </div>

        <div>
            <h2>Écosystème</h2>
            <ul>
                <li><a href="<?= e(url('/services/taysir-orientation-voyage')) ?>">Taysir Orientation Voyage</a></li>
                <li><a href="<?= e(url('/services/taysir-technologies')) ?>">Taysir Technologies</a></li>
                <li><a href="<?= e(url('/services/taysir-studio')) ?>">Taysir Studio</a></li>
                <li><a href="<?= e(url('/services/taysir-academie')) ?>">Taysir Académie</a></li>
                <?php foreach ($network as $item): ?>
                    <li><a href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($item['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div>
            <h2>Contact</h2>
            <address>
                <?= e($contact['address'] ?? '') ?><br>
                <a href="mailto:<?= e($contact['email'] ?? '') ?>"><?= e($contact['email'] ?? '') ?></a><br>
                <a href="tel:<?= e(preg_replace('/\s+/', '', $contact['phone'] ?? '')) ?>"><?= e($contact['phone'] ?? '') ?></a>
            </address>
        </div>

        <div>
            <h2>Navigation</h2>
            <ul>
                <?php foreach ($site->navigation() as $item): ?>
                    <li><a href="<?= e(url($item['url'])) ?>"><?= e($item['label']) ?></a></li>
                <?php endforeach; ?>
                <li><a href="<?= e(url('/#contact')) ?>">Contact</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom container">
        <span>© <?= date('Y') ?> <?= e($footer['copyright'] ?? 'Taysir Group Services.') ?></span>
        <a href="<?= e(($site->socials()[0] ?? ['url' => '#'])['url']) ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
    </div>
</footer>
