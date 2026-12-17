<?php
/**
 * Case à cocher
 *
 * @var string      $name
 * @var string      $label
 * @var string|null $labelHtml Libellé en HTML (non échappé, ex. avec un lien) : remplace $label
 * @var string|null $help      Texte d'aide sous la case, lu avec elle par les lecteurs d'écran
 * @var string      $value     (défaut '1')
 * @var bool        $checked
 * @var bool        $required
 * @var string|null $id
 */
$id ??= 'f-' . preg_replace('/[^a-z0-9_-]/i', '-', $name);
?>
<div class="form-check">
    <input class="form-check-input" type="checkbox" id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>" value="<?= esc($value ?? '1', 'attr') ?>"<?= ! empty($checked) ? ' checked' : '' ?><?= ! empty($required) ? ' required' : '' ?><?= ! empty($help) ? ' aria-describedby="' . esc($id, 'attr') . '-help"' : '' ?>>
    <label class="form-check-label" for="<?= esc($id, 'attr') ?>"><?= $labelHtml ?? esc($label) ?></label>
</div>
<?php if (! empty($help)): ?><div class="form-text" id="<?= esc($id, 'attr') ?>-help"><?= esc($help) ?></div><?php endif ?>
