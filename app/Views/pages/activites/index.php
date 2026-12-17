<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/carte.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/activites.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
// $catalogue : activités validées fournies par le contrôleur (ActiviteModele::pourCatalogue)
// $idsFavoris : activités en favori de l'utilisateur connecté (vide sinon)
$idsFavoris ??= [];
$groupes = [
    'categorie' => ['titre' => 'Catégorie', 'options' => [
        'culture' => 'Culture', 'nature' => 'Nature', 'sport' => 'Sport',
        'sorties' => 'Sorties', 'restaurants' => 'Restaurants', 'musique' => 'Musique',
    ]],
    'prix' => ['plafond' => max(10, ceil(max([0, ...array_column($catalogue, 'prix')]) / 10) * 10)],
    'accessibilite' => ['titre' => 'Accessibilité', 'options' => [
        'tram' => 'Desservi en tram', 'bus' => 'Desservi en bus', 'pmr' => 'Accès PMR',
    ]],
];
?>
<div class="bg-lh py-5 flex-grow-1">
    <div class="lh-container">
        <h1>Activités</h1>
        <p class="lh-lead mt-1 mb-4">Trouve l’activité qui te correspond parmi <?= count($catalogue) ?> activités au Havre.</p>
        <?= component('barre_recherche', [
            'placeholder' => 'Rechercher une activité…',
            'class' => 'activites-recherche mb-4',
        ]) ?>

        <div class="activites-contenu">
            <?= view('partials/filtres_carte', [
                'groupes' => $groupes,
                'filtres' => array_fill_keys(array_keys($groupes), []),
                'destination' => 'activites',
            ], ['saveData' => false]) ?>

            <section aria-label="Résultats" id="activites-resultats">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div role="status">
                        <strong id="compteur-activites"><?= count($catalogue) ?> résultats</strong>
                        <span class="text-muted-lh" id="criteres-actifs"></span>
                    </div>
                    <select class="form-select form-select-sm w-auto" aria-label="Trier les activités" id="tri-activites">
                        <option value="popularite">Trier par note</option>
                        <option value="prix">Prix croissant</option>
                        <option value="nom">Nom de A à Z</option>
                    </select>
                </div>
                <ul class="activites-grille list-unstyled mb-0">
                    <?php foreach ($catalogue as $activite): ?>
                        <li data-prix="<?= esc((string) $activite['prix'], 'attr') ?>"
                            data-note="<?= esc((string) $activite['note'], 'attr') ?>"
                            data-categories="<?= esc(implode('|', $activite['categories']), 'attr') ?>"
                            data-transport="<?= esc($activite['acces_transport'] ?? '', 'attr') ?>"
                            data-pmr="<?= (int) in_array($activite['acces_pmr'] ?? null, [true, 1, '1', 't', 'true'], true) ?>">
                            <?= component('carte_activite', [
                                'title' => $activite['nom'],
                                'category' => $activite['categories'][0] ?? null,
                                'image' => $activite['image'],
                                'address' => $activite['adresse'],
                                'hours' => $activite['text_horaire'],
                                'price' => $activite['tarif'],
                                'free' => $activite['tarif'] === 'Gratuit',
                                'rating' => $activite['note'],
                                'href' => site_url('activites/' . $activite['id_activite']),
                                'favorite' => in_array((int) $activite['id_activite'], $idsFavoris, true),
                                'favoriType' => 'Activite',
                                'favoriId' => (int) $activite['id_activite'],
                            ]) ?>
                        </li>
                    <?php endforeach ?>
                </ul>
                <p id="aucun-resultat" class="lh-panel p-4" hidden>Aucune activité ne correspond à ces critères.</p>
                <nav aria-label="Pages des activités" class="activites-pages d-flex justify-content-center gap-2"></nav>
            </section>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/activites.js') ?>"></script>
<?= $this->endSection() ?>
