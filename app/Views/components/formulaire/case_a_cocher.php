<?php
/**
 * Case à cocher
 *
 * @var string      $name
 * @var string      $label
 * @var string      $value   (défaut '1')
 * @var bool        $checked
 * @var bool        $required
 * @var string|null $id
 */
$id ??= 'f-' . preg_replace('/[^a-z0-9_-]/i', '-', $name);
?>
<div class="form-check">
    <input class="form-check-input" type="checkbox" id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>" value="<?= esc($value ?? '1', 'attr') ?>"<?= ! empty($checked) ? ' checked' : '' ?><?= ! empty($required) ? ' required' : '' ?>>
    <label class="form-check-label" for="<?= esc($id, 'attr') ?>"><?= esc($label) ?></label>
</div>
