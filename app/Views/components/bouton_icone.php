<?php
/**
 * Bouton icône rond (favoris, réseaux sociaux…)
 *
 * @var string      $icon     Chemin de l'icône depuis assets/img/icons (ex. 'interface/heart-nav')
 * @var string|null $iconActive Icône affichée à la place quand aria-pressed="true" (ex. cœur rouge des favoris)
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
$imgTag       = static fn (string $name, string $class): string => '<img class="' . $class . '" src="' . esc(icon_url($name), 'attr') . '" alt="" width="' . $size . '" height="' . $size . '">';
$img          = $imgTag($icon, 'btn-icon-img') . (! empty($iconActive) ? $imgTag($iconActive, 'btn-icon-img-active') : '');
?>
<?php if (! empty($href)): ?>
<a href="<?= esc($href, 'attr') ?>" class="<?= esc($classes, 'attr') ?>" aria-label="<?= esc($label, 'attr') ?>"<?= lh_attrs($attrs ?? []) ?>><?= $img ?></a>
<?php else: ?>
<button type="button" class="<?= esc($classes, 'attr') ?>" aria-label="<?= esc($label, 'attr') ?>"<?= lh_attrs($attrs ?? []) ?>><?= $img ?></button>
<?php endif ?>
