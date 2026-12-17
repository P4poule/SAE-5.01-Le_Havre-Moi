<?php
/**
 * Mon espace – Mes favoris : activités, événements et bons plans enregistrés, filtrables par type.
 *
 * Front-end seulement pour l'instant (voir docs/backend-favoris.md) :
 * - sans $favoris fourni par le contrôleur, la page affiche des exemples tirés de la maquette ;
 * - le cœur retire ou remet en favori via les routes existantes compte/favoris/{retirer|ajouter}/{Type}/{utilisateur}/{id}
 *   (contrôleur Favoris) ; la carte reste affichée (grisée) pour rattraper un clic par erreur. En mode exemple, rien n'est envoyé.
 *
 * @var list<array>|null $favoris Paramètres du composant carte_favori
 */
$demonstration = ! isset($favoris);
$favoris ??= [
    ['type' => 'activite', 'id' => 1, 'name' => 'MuMa – Musée d’art moderne', 'image' => base_url('assets/img/photos/museum.svg'), 'category' => 'Culture', 'href' => site_url('activites/1'),
        'infos' => [['interface/pin', '2 bd Clemenceau'], ['categories/euro', 'Gratuit -26 ans']]],
    ['type' => 'activite', 'id' => 2, 'name' => 'Plage du Havre', 'image' => base_url('assets/img/photos/beach.svg'), 'category' => 'Nature', 'href' => site_url('activites/2'),
        'infos' => [['interface/pin', 'Bd Albert 1er'], ['categories/euro', 'Accès libre']]],
    ['type' => 'activite', 'id' => 3, 'name' => 'Jardins suspendus', 'image' => base_url('assets/img/photos/jardins.svg'), 'category' => 'Nature', 'href' => site_url('activites/3'),
        'infos' => [['interface/pin', 'Rue du Fort'], ['interface/clock', '10h30 – 18h']]],
    ['type' => 'evenement', 'id' => 1, 'name' => 'Soirée d’intégration étudiante', 'image' => base_url('assets/img/photos/volcan.svg'), 'category' => 'Soirée', 'href' => site_url('evenements/1'),
        'infos' => [['categories/cal', '14 novembre · 19h'], ['interface/pin', 'Docks Vauban']]],
    ['type' => 'evenement', 'id' => 2, 'name' => 'Nocturne gratuite au MuMa', 'image' => base_url('assets/img/photos/museum.svg'), 'category' => 'Culture', 'href' => site_url('evenements/2'),
        'infos' => [['categories/cal', '28 novembre · 18h'], ['interface/pin', 'MuMa']]],
];

$types = [
    'activite'  => ['Activités', 'Aucune activité en favori pour l’instant', 'Explorer les activités', site_url('activites')],
    'evenement' => ['Événements', 'Aucun événement en favori pour l’instant', 'Explorer les événements', site_url('evenements')],
    'bon_plan'  => ['Bons plans', 'Aucun bon plan en favori pour l’instant', 'Explorer les bons plans', site_url('bons-plans')],
];
$compte = array_count_values(array_column($favoris, 'type'));
$total  = count($favoris);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/favoris.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-compte">
        <header class="mb-4 mb-lg-5">
            <h1 class="fw-bolder mb-1">Mon espace</h1>
            <p class="lh-lead mb-0">Retrouve toutes les activités, événements et bons plans que tu as enregistrés.</p>
        </header>

        <div class="row g-4">
            <?= view('partials/compte_menu', ['compteActif' => 'favoris'], ['saveData' => false]) ?>

            <section class="col-lg-9" id="favoris" aria-labelledby="t-favoris"
                     data-retirer="<?= site_url('compte/favoris/retirer') ?>" data-ajouter="<?= site_url('compte/favoris/ajouter') ?>" data-utilisateur="<?= (int) session('user_id') ?>"<?= $demonstration ? ' data-demonstration' : '' ?>>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <h2 id="t-favoris" class="h3 fw-bold mb-0">Mes favoris</h2>
                    <p class="small text-muted-lh mb-0" role="status" id="favoris-total"><?= $total ?> élément<?= $total > 1 ? 's' : '' ?> enregistré<?= $total > 1 ? 's' : '' ?></p>
                </div>

                <div class="d-flex flex-wrap gap-2 mb-4" role="radiogroup" aria-label="Type de favori">
                    <?= component('pastille', ['label' => 'Tout (' . $total . ')', 'name' => 'type-favori', 'value' => 'tout', 'type' => 'radio', 'active' => true, 'id' => 'favoris-tout']) ?>
                    <?php foreach ($types as $type => [$label]): ?>
                    <?= component('pastille', ['label' => $label . ' (' . ($compte[$type] ?? 0) . ')', 'name' => 'type-favori', 'value' => $type, 'type' => 'radio', 'id' => 'favoris-' . $type]) ?>
                    <?php endforeach ?>
                </div>

                <div class="lh-favoris-grille" id="favoris-grille">
                    <?php foreach ($favoris as $favori): ?>
                        <?= component('carte_favori', $favori) ?>
                    <?php endforeach ?>
                </div>

                <?php // Encarts « aucun favori » : un général pour « Tout » (aucun favori du tout), un par type sur son onglet ?>
                <div class="lh-favoris-vide" data-vide="tout" hidden>
                    <i class="bi bi-heart" aria-hidden="true"></i>
                    <p class="fw-bold mb-1">Aucun favori pour l’instant</p>
                    <p class="small text-muted-lh">Clique sur le cœur d’une fiche pour la retrouver ici.</p>
                    <?= component('bouton', ['label' => 'Explorer les activités', 'variant' => 'secondary', 'size' => 'sm', 'href' => site_url('activites')]) ?>
                </div>
                <?php foreach ($types as $type => [, $vide, $bouton, $lien]): ?>
                <div class="lh-favoris-vide" data-vide="<?= $type ?>" hidden>
                    <i class="bi bi-heart" aria-hidden="true"></i>
                    <p class="fw-bold mb-1"><?= esc($vide) ?></p>
                    <p class="small text-muted-lh">Clique sur le cœur d’une fiche pour la retrouver ici.</p>
                    <?= component('bouton', ['label' => $bouton, 'variant' => 'secondary', 'size' => 'sm', 'href' => $lien]) ?>
                </div>
                <?php endforeach ?>

                <p class="lh-favoris-erreur" id="favoris-erreur" role="alert" hidden></p>
            </section>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/favoris.js') ?>"></script>
<?= $this->endSection() ?>
