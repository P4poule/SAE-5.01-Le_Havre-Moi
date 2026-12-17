<?php
/**
 * Fourchette en euros. Utiliser un préfixe distinct pour chaque instance.
 * @var string $prefixe Noms des champs : {prefixe}_min et {prefixe}_max.
 * @var string $legende
 * @var float $plafond Limite initiale du curseur, extensible par saisie.
 * @var float|null $minimum
 * @var float|null $maximum
 */
$prefixe ??= 'prix';
$pas = 0.5;
$plafond = max($pas, ceil((float) ($plafond ?? 50) / $pas) * $pas);
?>
<fieldset class="lh-fourchette-prix" data-plafond="<?= esc((string) $plafond, 'attr') ?>">
    <legend class="float-none fs-6 fw-bold mb-1"><?= esc($legende ?? 'Prix') ?></legend>
    <div class="d-flex gap-2">
        <?php foreach (['min' => 'Min. (€)', 'max' => 'Max. (€)'] as $borne => $libelle): ?>
            <?= component('formulaire/champ', [
                'name'  => $prefixe . '_' . $borne,
                'label' => $libelle,
                'type'  => 'number',
                'value' => $borne === 'min' ? ($minimum ?? '') : ($maximum ?? ''),
                'attrs' => ['min' => 0, 'step' => $pas, 'inputmode' => 'decimal'],
            ]) ?>
        <?php endforeach ?>
    </div>
    <div class="lh-echelle-prix">
        <input type="range" min="0" step="<?= $pas ?>" aria-label="Prix minimum en euros">
        <input type="range" min="0" step="<?= $pas ?>" aria-label="Prix maximum en euros">
    </div>
    <small class="text-danger" role="alert" hidden>Le minimum doit être inférieur ou égal au maximum.</small>
</fieldset>
