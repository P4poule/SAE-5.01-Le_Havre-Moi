<?php $nombreFiltres = array_sum(array_map('count', $filtres)); ?>
<form class="carte-panneau carte-filtres" method="get" action="<?= site_url('carte') ?>" aria-label="Filtres de la carte">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="h3 d-flex align-items-center gap-1">
            <i class="bi bi-filter text-primary" aria-hidden="true"></i>
            <span class="d-none d-lg-inline">Filtres</span>
            <button type="button" class="carte-basculer d-lg-none" data-bs-toggle="collapse"
                    data-bs-target="#criteres-carte" aria-expanded="false" aria-controls="criteres-carte">
                Filtres<span id="nombre-filtres"><?= $nombreFiltres ? ' (' . $nombreFiltres . ')' : '' ?></span>
                <i class="bi bi-chevron-down" aria-hidden="true"></i>
            </button>
        </h2>
        <button type="reset" class="carte-reinitialiser">Réinitialiser</button>
    </div>

    <div class="collapse d-lg-block" id="criteres-carte">
        <?php foreach ($groupes as $nom => $groupe): ?>
            <?php if ($nom === 'accessibilite'): ?>
                <div class="mt-3">
                    <?= component('formulaire/fourchette_prix', [
                        'plafond' => max(10, ceil((float) max([0, ...array_column($activites, 'prix')]) / 10) * 10),
                    ]) ?>
                </div>
            <?php endif ?>
            <fieldset class="mt-3">
                <legend class="float-none fs-6 fw-bold mb-1"><?= esc($groupe['titre']) ?></legend>
                <?php foreach ($groupe['options'] as $valeur => $libelle): ?>
                    <?= component('formulaire/case_a_cocher', [
                        'id'      => 'carte-' . $nom . '-' . $valeur,
                        'name'    => $nom . '[]',
                        'value'   => $valeur,
                        'label'   => $libelle,
                        'checked' => in_array($valeur, $filtres[$nom], true),
                    ]) ?>
                <?php endforeach ?>
            </fieldset>
        <?php endforeach ?>

        <?= component('bouton', [
            'type'  => 'submit',
            'label' => 'Appliquer',
            'block' => true,
            'class' => 'mt-3',
        ]) ?>
    </div>
</form>
