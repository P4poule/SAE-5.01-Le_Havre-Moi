<?php
/**
 * Barre de recherche
 *
 * @var string      $action      URL du formulaire (défaut : page courante)
 * @var string      $name        Nom du champ (défaut 'q')
 * @var string      $value       Valeur actuelle
 * @var string      $placeholder
 * @var string|null $button      Libellé d'un bouton d'envoi intégré à droite (ex. 'Rechercher')
 * @var string      $size        'md' (défaut) | 'lg' (grande barre du bandeau d'accueil)
 * @var string      $class       Classes sur le conteneur (ex. 'w-100')
 */
$classes = trim('lh-search ' . (($size ?? 'md') === 'lg' ? 'lh-search-lg ' : '') . ($class ?? ''));
?>
<form action="<?= esc($action ?? current_url(), 'attr') ?>" method="get" role="search" class="<?= esc($classes, 'attr') ?>">
    <img src="<?= esc(icon_url('interface/search'), 'attr') ?>" alt="" width="16" height="16">
    <input type="search" name="<?= esc($name ?? 'q', 'attr') ?>" value="<?= esc($value ?? '', 'attr') ?>" placeholder="<?= esc($placeholder ?? 'Rechercher…', 'attr') ?>" aria-label="<?= esc($placeholder ?? 'Rechercher', 'attr') ?>">
    <?php if (! empty($button)): ?>
    <?= component('bouton', ['label' => $button, 'type' => 'submit', 'size' => 'sm']) ?>
    <?php endif ?>
</form>
