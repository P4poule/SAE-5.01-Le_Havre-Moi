<?php
/**
 * Chip de filtre (catégorie). Rendu sous forme de case à cocher stylée,
 * utilisable directement dans un formulaire de filtres.
 *
 * @var string      $label
 * @var string      $name        Nom du champ (ex. 'categories[]')
 * @var string      $value       Valeur envoyée
 * @var bool        $active      Coché par défaut
 * @var string|null $icon        Icône à l'état normal (nom dans assets/img/icons)
 * @var string|null $iconActive  Icône blanche à l'état actif. Absente : l'icône normale est passée en blanc en CSS.
 * @var string      $type        'checkbox' (défaut) | 'radio'
 * @var string|null $id
 */
$id ??= 'chip-' . bin2hex(random_bytes(4));
?>
<input type="<?= esc($type ?? 'checkbox', 'attr') ?>" class="btn-check" id="<?= esc($id, 'attr') ?>" name="<?= esc($name ?? 'categories[]', 'attr') ?>" value="<?= esc($value ?? $label, 'attr') ?>" autocomplete="off"<?= ! empty($active) ? ' checked' : '' ?>>
<label class="lh-chip" for="<?= esc($id, 'attr') ?>">
    <?php if (! empty($icon)): ?>
    <img class="<?= ! empty($iconActive) ? 'lh-chip-icon' : 'lh-chip-icon lh-chip-icon-invert' ?>" src="<?= esc(icon_url($icon), 'attr') ?>" alt="" width="15" height="15">
    <?php endif ?>
    <?php if (! empty($iconActive)): ?>
    <img class="lh-chip-icon-active" src="<?= esc(icon_url($iconActive), 'attr') ?>" alt="" width="15" height="15">
    <?php endif ?>
    <?= esc($label) ?>
</label>
