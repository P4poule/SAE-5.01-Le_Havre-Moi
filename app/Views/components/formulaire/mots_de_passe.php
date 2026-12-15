<?php
/**
 * Couple « mot de passe + confirmation » (inscription, réinitialisation).
 * La correspondance des deux champs est vérifiée par assets/js/authentification.js.
 *
 * @var string $label Libellé du premier champ (défaut 'Mot de passe')
 */
?>
<?= component('formulaire/champ', [
    'name'        => 'mot_de_passe',
    'label'       => $label ?? 'Mot de passe',
    'type'        => 'password',
    'placeholder' => '••••••••••',
    'required'    => true,
    'help'        => '8 caractères, dont une majuscule et un chiffre.',
    'attrs'       => ['autocomplete' => 'new-password', 'minlength' => 8, 'pattern' => '(?=.*[A-ZÀ-ÖØ-Þ])(?=.*[0-9]).{8,}'],
]) ?>
<?= component('formulaire/champ', [
    'name'        => 'confirmation',
    'label'       => 'Confirmer le mot de passe',
    'type'        => 'password',
    'placeholder' => '••••••••••',
    'required'    => true,
    'attrs'       => ['autocomplete' => 'new-password'],
]) ?>
