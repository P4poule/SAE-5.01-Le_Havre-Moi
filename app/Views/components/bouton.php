<?php
/**
 * Bouton
 *
 * @var string      $label    Texte du bouton
 * @var string      $variant  'primary' (défaut) | 'secondary' | 'sun' (bon plan)
 * @var string|null $href     Si renseigné, rend un <a> au lieu d'un <button>
 * @var string|null $icon     Chemin d'une icône depuis assets/img/icons, sans .svg (ex. 'interface/user')
 * @var string      $size     'md' (défaut) | 'sm'
 * @var bool        $block    Prend toute la largeur
 * @var string      $type     Type du <button> : 'button' (défaut) | 'submit'
 * @var string      $class    Classes supplémentaires
 * @var array       $attrs    Attributs HTML supplémentaires
 */
$variants = ['primary' => 'btn-primary', 'secondary' => 'btn-outline-primary', 'sun' => 'btn-sun'];
$classes  = trim(implode(' ', array_filter([
    'btn',
    $variants[$variant ?? 'primary'] ?? 'btn-primary',
    ($size ?? 'md') === 'sm' ? 'btn-sm' : null,
    ! empty($block) ? 'w-100' : null,
    $class ?? null,
])));
$inner = (! empty($icon) ? '<img src="' . esc(icon_url($icon), 'attr') . '" alt="" width="16" height="16">' : '') . esc($label);
?>
<?php if (! empty($href)): ?>
<a href="<?= esc($href, 'attr') ?>" class="<?= esc($classes, 'attr') ?>"<?= lh_attrs($attrs ?? []) ?>><?= $inner ?></a>
<?php else: ?>
<button type="<?= esc($type ?? 'button', 'attr') ?>" class="<?= esc($classes, 'attr') ?>"<?= lh_attrs($attrs ?? []) ?>><?= $inner ?></button>
<?php endif ?>
