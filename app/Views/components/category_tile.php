<?php
/**
 * Tuile de catégorie (92×92)
 *
 * @var string $label
 * @var string $icon  Nom de l'icône 26px (culture, leaf, sport, music, food, people, compass, map, cal, tag, bus, heart)
 * @var string $href
 */
?>
<a href="<?= esc($href ?? '#', 'attr') ?>" class="lh-category">
    <img src="<?= esc(icon_url($icon), 'attr') ?>" alt="" width="26" height="26">
    <?= esc($label) ?>
</a>
