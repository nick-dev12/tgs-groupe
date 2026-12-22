<?php
$ribbonWords = ['Digital', 'Formation', 'Image', 'Mobilité', 'Commerce', 'Conseil'];
?>
<div class="hu-ribbon" aria-hidden="true">
    <div class="hu-ribbon-track">
        <?php for ($loop = 0; $loop < 4; $loop++): ?>
            <?php foreach ($ribbonWords as $wordIndex => $word): ?>
                <span class="hu-ribbon-word<?= $wordIndex % 2 === 1 ? ' hu-ribbon-word-outline' : '' ?>"><?= e($word) ?></span>
                <span class="hu-ribbon-star">✦</span>
            <?php endforeach; ?>
        <?php endfor; ?>
    </div>
</div>
