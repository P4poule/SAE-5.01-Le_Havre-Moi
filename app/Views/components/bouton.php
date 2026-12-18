<?php
/**
 * Bouton
 *
 * @var string      $label    Texte du bouton
 * @var string      $variant  'primary' (défaut) | 'secondary' | 'sun' (bon plan)
 * @var string|null $href     Si renseigné, rend un <a> au lieu d'un <button>
 * @var string|null $icon     Chemin d'une icône depuis assets/img/icons, sans .svg (ex. 'interface/user')
 * @var string|null $labelActive Texte affiché à la place quand aria-pressed="true" (ex. favoris), avec $iconActive
 * @var string|null $iconActive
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
$contenu = static fn (?string $icone, string $texte): string => (! empty($icone) ? '<img src="' . esc(icon_url($icone), 'attr') . '" alt="" width="16" height="16">' : '') . esc($texte);
$inner   = $contenu($icon ?? null, $label);
if (! empty($labelActive)) {
    $inner = '<span class="btn-etat">' . $inner . '</span><span class="btn-etat-actif">' . $contenu($iconActive ?? $icon ?? null, $labelActive) . '</span>';
}
?>
<?php if (! empty($href)): ?>
<a href="<?= esc($href, 'attr') ?>" class="<?= esc($classes, 'attr') ?>"<?= lh_attrs($attrs ?? []) ?>><?= $inner ?></a>
<?php else: ?>
<button type="<?= esc($type ?? 'button', 'attr') ?>" class="<?= esc($classes, 'attr') ?>"<?= lh_attrs($attrs ?? []) ?>><?= $inner ?></button>
<?php endif ?>
