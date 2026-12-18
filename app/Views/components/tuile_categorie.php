<?php
/**
 * Tuile de catégorie (92×92)
 *
 * @var string $label
 * @var string $icon    Icône 26px du dossier categories/ (ex. 'categories/culture' ; culture, leaf, sport, music, food, people, compass, map, cal, tag, bus, heart, grid, search, euro)
 * @var string $href
 * @var string $variant 'default' (tuile bleu pâle 92×92) | 'hero' (icône dans un carré blanc, libellé blanc dessous : bandeau de l'accueil)
 */
$classes = 'lh-category' . (($variant ?? 'default') === 'hero' ? ' lh-category-hero' : '');
?>
<a<?= lh_lien($href ?? '#', $reserve ?? false) ?> class="<?= $classes ?>">
    <span class="lh-category-icon"><img src="<?= esc(icon_url($icon), 'attr') ?>" alt="" width="26" height="26"></span>
    <?= esc($label) ?>
</a>
