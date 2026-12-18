<?php
/**
 * Bons plans : cartes filtrées par type d'offre.
 *
 * @var list<array> $catalogue  Lignes de BonPlanModele::pourCatalogue()
 * @var string|null $offre      null (tous) | 'gratuit' | 'reduction'
 * @var list<int>   $idsFavoris
 */
$offres = ['' => 'Tous', 'gratuit' => 'Gratuit', 'reduction' => 'Réductions'];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/activites.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-lh py-5 flex-grow-1">
    <div class="lh-container">
        <h1>Bons plans étudiants</h1>
        <p class="lh-lead mt-1 mb-4">Réductions et avantages pour profiter du Havre sans se ruiner.</p>

        <nav class="d-flex flex-wrap gap-2 mb-4" aria-label="Filtrer les bons plans">
            <?php foreach ($offres as $cle => $libelle): ?>
            <a class="lh-chip<?= $cle === (string) $offre ? ' active' : '' ?>" href="<?= site_url('bons-plans') . ($cle !== '' ? '?offre=' . $cle : '') ?>"<?= $cle === (string) $offre ? ' aria-current="page"' : '' ?>><?= $libelle ?></a>
            <?php endforeach ?>
        </nav>

        <h2 class="visually-hidden">Liste des bons plans</h2>
        <?php if ($catalogue === []): ?>
        <p class="lh-panel p-4 mb-0">Aucun bon plan <?= $offre !== null ? 'de ce type ' : '' ?>pour le moment.</p>
        <?php endif ?>
        <ul class="activites-grille list-unstyled mb-0">
            <?php foreach ($catalogue as $bonPlan): ?>
            <li>
                <?= component('carte_activite', [
                    'title'      => $bonPlan['nom'],
                    'image'      => $bonPlan['image'],
                    'resume'     => $bonPlan['description'],
                    'price'      => $bonPlan['tarif'],
                    'promo'      => $bonPlan['remise'] !== null && $bonPlan['tarif'] !== 'Gratuit' ? '-' . $bonPlan['remise'] . ' %' : null,
                    'cta'        => 'Voir le bon plan',
                    'href'       => site_url('bons-plans/' . $bonPlan['id_bon_plan']),
                    'favorite'   => in_array((int) $bonPlan['id_bon_plan'], $idsFavoris, true),
                    'favoriType' => 'BonPlan',
                    'favoriId'   => (int) $bonPlan['id_bon_plan'],
                ]) ?>
            </li>
            <?php endforeach ?>
        </ul>
    </div>
</div>
<?= $this->endSection() ?>
