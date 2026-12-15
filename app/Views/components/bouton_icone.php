<?php
/**
 * Bouton icône rond (favoris, réseaux sociaux…)
 *
 * @var string      $icon     Nom de l'icône (assets/img/icons)
 * @var string      $label    Libellé accessible (aria-label), obligatoire
 * @var string|null $href     Rend un <a> si renseigné
 * @var string      $variant  'default' (40px, bord gris) | 'small' (34px, sans bord) | 'dark' (38px, sur fond bleu)
 * @var int         $iconSize Taille de l'icône en px (défaut 18)
 * @var string      $class
 * @var array       $attrs
 */
$variantClass = ['small' => 'btn-icon-sm', 'dark' => 'btn-icon-dark'][$variant ?? 'default'] ?? '';
$classes      = trim('btn btn-icon ' . $variantClass . ' ' . ($class ?? ''));
$size         = (int) ($iconSize ?? 18);
$img          = '<img src="' . esc(icon_url($icon), 'attr') . '" alt="" width="' . $size . '" height="' . $size . '">';
?>
<?php if (! empty($href)): ?>
<a href="<?= esc($href, 'attr') ?>" class="<?= esc($classes, 'attr') ?>" aria-label="<?= esc($label, 'attr') ?>"<?= lh_attrs($attrs ?? []) ?>><?= $img ?></a>
<?php else: ?>
<button type="button" class="<?= esc($classes, 'attr') ?>" aria-label="<?= esc($label, 'attr') ?>"<?= lh_attrs($attrs ?? []) ?>><?= $img ?></button>
<?php endif ?>
