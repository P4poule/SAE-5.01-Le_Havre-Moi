<?php
/**
 * En-tête de section : titre H2, sous-titre et lien « voir tout »
 *
 * @var string      $title
 * @var string|null $subtitle
 * @var string|null $linkLabel
 * @var string|null $linkHref
 * @var string      $class
 */
?>
<div class="<?= esc(trim('lh-section-header ' . ($class ?? '')), 'attr') ?>">
    <div>
        <h2><?= esc($title) ?></h2>
        <?php if (! empty($subtitle)): ?><p class="lh-lead"><?= esc($subtitle) ?></p><?php endif ?>
    </div>
    <?php if (! empty($linkLabel)): ?>
    <a href="<?= esc($linkHref ?? '#', 'attr') ?>" class="lh-link-arrow">
        <?= esc($linkLabel) ?>
        <img src="<?= esc(icon_url('interface/chev'), 'attr') ?>" alt="" width="15" height="15">
    </a>
    <?php endif ?>
</div>
