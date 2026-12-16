<?php
/**
 * Champ de formulaire avec libellé et message d'erreur
 *
 * @var string      $name
 * @var string      $label
 * @var string      $type         'text' (défaut) | 'email' | 'password' | 'textarea' …
 * @var string|null $value        Valeur (défaut : old($name))
 * @var string|null $placeholder
 * @var string|null $error        Message d'erreur de validation
 * @var string|null $help         Texte d'aide sous le champ
 * @var bool        $required
 * @var string|null $id
 * @var array       $attrs        Attributs supplémentaires (autocomplete, rows…)
 * @var bool        $toggle       Champ 'password' : bouton œil pour afficher le texte (défaut true)
 * @var string|null $suffix       Texte fixe accolé à droite du champ (ex. '@etu.univ-lehavre.fr')
 */
$id    ??= 'f-' . preg_replace('/[^a-z0-9_-]/i', '-', $name);
$type  ??= 'text';
$toggle = $type === 'password' && ($toggle ?? true);
$value = $type === 'password' ? '' : ($value ?? old($name) ?? '');
$cls   = 'form-control' . (! empty($error) ? ' is-invalid' : '');
// Le message d'erreur et le texte d'aide sont lus par les lecteurs d'écran avec le champ
$describedBy = trim((! empty($error) ? $id . '-error ' : '') . (! empty($help) ? $id . '-help' : ''));
$common = ' id="' . esc($id, 'attr') . '" name="' . esc($name, 'attr') . '" class="' . $cls . '"'
    . (! empty($placeholder) ? ' placeholder="' . esc($placeholder, 'attr') . '"' : '')
    . (! empty($required) ? ' required' : '')
    . ($describedBy !== '' ? ' aria-describedby="' . esc($describedBy, 'attr') . '"' : '')
    . lh_attrs($attrs ?? []);
?>
<div class="mb-3">
    <label for="<?= esc($id, 'attr') ?>" class="form-label"><?= esc($label) ?></label>
    <?php if ($type === 'textarea'): ?>
    <textarea<?= $common ?>><?= esc($value) ?></textarea>
    <?php elseif ($toggle): ?>
    <div class="lh-password">
        <input type="password" value=""<?= $common ?>>
        <button type="button" class="lh-password-toggle" aria-controls="<?= esc($id, 'attr') ?>" aria-pressed="false" aria-label="Afficher le mot de passe" data-lh-password-toggle>
            <i class="bi bi-eye" aria-hidden="true"></i>
        </button>
    </div>
    <?php elseif (! empty($suffix)): ?>
    <div class="input-group lh-input-suffix">
        <input type="<?= esc($type, 'attr') ?>" value="<?= esc($value, 'attr') ?>"<?= $common ?>>
        <span class="input-group-text"><?= esc($suffix) ?></span>
    </div>
    <?php else: ?>
    <input type="<?= esc($type, 'attr') ?>" value="<?= esc($value, 'attr') ?>"<?= $common ?>>
    <?php endif ?>
    <?php // Le champ étant enveloppé, la règle Bootstrap « .is-invalid ~ .invalid-feedback » ne s'applique plus : d-block ?>
    <?php if (! empty($error)): ?><div class="invalid-feedback<?= $toggle || ! empty($suffix) ? ' d-block' : '' ?>" id="<?= esc($id, 'attr') ?>-error"><?= esc($error) ?></div><?php endif ?>
    <?php if (! empty($help)): ?><div class="form-text" id="<?= esc($id, 'attr') ?>-help"><?= esc($help) ?></div><?php endif ?>
</div>
