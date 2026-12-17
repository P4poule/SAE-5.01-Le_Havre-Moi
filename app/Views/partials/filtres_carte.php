<?php $nombreFiltres = array_sum(array_map('count', $filtres)); ?>
<form class="lh-panel lh-carte-filtres" method="get" action="<?= site_url($destination ?? 'carte') ?>" aria-label="Filtres des activités">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="h3 d-flex align-items-center gap-1">
            <img src="<?= esc(icon_url('interface/filtre'), 'attr') ?>" alt="" width="18" height="18">
            <span class="d-none d-lg-inline">Filtres</span>
            <button type="button" class="lh-carte-basculer d-lg-none" data-bs-toggle="collapse"
                    data-bs-target="#criteres-carte" aria-expanded="false" aria-controls="criteres-carte">
                Filtres<span id="nombre-filtres"><?= $nombreFiltres ? ' (' . $nombreFiltres . ')' : '' ?></span>
                <img class="lh-carte-chevron" src="<?= esc(icon_url('interface/chev'), 'attr') ?>" alt="" width="15" height="15">
            </button>
        </h2>
        <button type="reset" class="lh-carte-reinitialiser">Réinitialiser</button>
    </div>

    <div class="collapse d-lg-block" id="criteres-carte">
        <?php foreach ($groupes as $nom => $groupe): ?>
            <?php // Groupe « prix » fourni par la page (activités) : fourchette à la place des cases à cocher ?>
            <?php if ($nom === 'prix' && isset($groupe['plafond'])): ?>
                <div class="mt-3">
                    <?= component('formulaire/fourchette_prix', $groupe) ?>
                </div>
                <?php continue ?>
            <?php endif ?>
            <?php // Sinon (carte) : fourchette calculée sur les activités affichées, avant l'accessibilité ?>
            <?php if ($nom === 'accessibilite' && ! isset($groupes['prix']) && isset($activites)): ?>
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
                        'id'      => 'carte-' . $nom . '-' . preg_replace('/[^a-z0-9_-]+/i', '-', (string) $valeur),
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
