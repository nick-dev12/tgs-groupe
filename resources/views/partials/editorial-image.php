<?php
$name = $image[0] ?? '';
$alt = $image[1] ?? '';
$class = $class ?? '';
$loading = $loading ?? 'lazy';
$fetchpriority = $fetchpriority ?? null;
$relativePath = 'img/editorial/' . $name . '.webp';
$sourcePath = base_path('public/assets/' . $relativePath);
$width = null;
$height = null;

if (is_file($sourcePath)) {
    $dimensions = getimagesize($sourcePath);
    $width = $dimensions[0] ?? null;
    $height = $dimensions[1] ?? null;
}

$srcset = [];
foreach ([420, 480, 720, 768] as $candidateWidth) {
    $candidateName = $name . '-' . $candidateWidth . '.webp';
    if (is_file(base_path('public/assets/img/editorial/' . $candidateName))) {
        $srcset[] = asset('img/editorial/' . $candidateName) . ' ' . $candidateWidth . 'w';
    }
}

if ($width) {
    $srcset[] = asset($relativePath) . ' ' . $width . 'w';
}

if (!isset($sizes)) {
    $sizes = match (true) {
        str_contains($class, 'service-photo') => '(max-width: 720px) calc(100vw - 28px), (max-width: 1080px) calc(50vw - 30px), 580px',
        str_contains($class, 'method-photo') => '(max-width: 720px) calc(100vw - 28px), (max-width: 1080px) calc(50vw - 30px), 280px',
        str_contains($class, 'project-photo') => '(max-width: 720px) calc(100vw - 28px), (max-width: 1080px) calc(50vw - 30px), 380px',
        str_contains($class, 'mission-photo') => '(max-width: 1080px) calc(100vw - 40px), 620px',
        str_contains($class, 'faq-photo'), str_contains($class, 'contact-photo') => '(max-width: 1080px) calc(100vw - 40px), 540px',
        str_contains($class, 'ecosystem-photo'), str_contains($class, 'proof-photo') => '(max-width: 1180px) calc(100vw - 40px), 1180px',
        default => '100vw',
    };
}
?>
<img class="editorial-photo <?= e($class) ?>"
    src="<?= e(asset($relativePath)) ?>"
    <?php if ($srcset): ?>srcset="<?= e(implode(', ', $srcset)) ?>" sizes="<?= e($sizes) ?>"<?php endif; ?>
    <?php if ($width && $height): ?>width="<?= e($width) ?>" height="<?= e($height) ?>"<?php endif; ?>
    alt="<?= e($alt) ?>"
    loading="<?= e($loading) ?>"<?php if ($fetchpriority): ?> fetchpriority="<?= e($fetchpriority) ?>"<?php endif; ?> decoding="async">
