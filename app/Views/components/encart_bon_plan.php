<?php
/**
 * Encart bon plan (fond bleu dégradé, badge jaune, bouton jaune, étiquette décorative)
 *
 * @var string      $title
 * @var string|null $text
 * @var string      $badge       Libellé du badge (défaut 'Bon plan')
 * @var string      $linkLabel   Libellé du bouton
 * @var string      $linkHref
 * @var string      $headingTag  Niveau du titre (défaut 'h2')
 * @var string      $class
 */
$tag = in_array($headingTag ?? 'h2', ['h2', 'h3'], true) ? $headingTag ?? 'h2' : 'h2';
?>
<aside class="<?= esc(trim('lh-promo ' . ($class ?? '')), 'attr') ?>">
    <?= component('badge', ['label' => $badge ?? 'Bon plan', 'variant' => 'promo', 'class' => 'lh-promo-badge']) ?>
    <<?= $tag ?> class="lh-promo-title"><?= esc($title) ?></<?= $tag ?>>
    <?php if (! empty($text)): ?><p class="lh-promo-text"><?= esc($text) ?></p><?php endif ?>
    <?php if (! empty($linkLabel)): ?>
    <?= component('bouton', ['label' => $linkLabel, 'href' => $linkHref ?? '#', 'variant' => 'sun', 'size' => 'sm']) ?>
    <?php endif ?>
    <img class="lh-promo-deco" src="<?= esc(icon_url('categories/tag'), 'attr') ?>" alt="" width="26" height="26">
</aside>
