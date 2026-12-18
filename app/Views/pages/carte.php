<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/vendor/leaflet/leaflet.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/vendor/leaflet.markercluster/MarkerCluster.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/carte.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-lh py-5">
    <div class="lh-container">
        <h1>Carte interactive</h1>
        <p class="lh-lead mt-1 mb-4">Explore Le Havre en un coup d’œil.</p>

        <div class="lh-carte-grille">
            <?= $this->include('partials/filtres_carte') ?>

            <section class="lh-carte-zone" aria-label="Carte interactive du Havre">
                <div id="carte" aria-label="Plan du Havre"></div>

                <?= component('barre_recherche', [
                    'action'      => site_url('carte'),
                    'value'       => $recherche,
                    'placeholder' => 'Rechercher un lieu…',
                    'class'       => 'lh-carte-recherche',
                ]) ?>

                <div class="lh-carte-commandes d-flex flex-column gap-2" role="group" aria-label="Commandes de la carte">
                    <?php foreach (['agrandir' => 'Zoom avant', 'reduire' => 'Zoom arrière', 'recentrer' => 'Recentrer sur Le Havre'] as $action => $libelle): ?>
                        <?= component('bouton_icone', [
                            'icon'  => 'interface/' . $action,
                            'label' => $libelle,
                            'attrs' => ['data-carte' => $action, 'title' => $libelle, 'aria-controls' => 'carte'],
                        ]) ?>
                    <?php endforeach ?>
                </div>
            </section>

            <?= $this->include('partials/resultats_carte') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/leaflet/leaflet.js') ?>"></script>
<script src="<?= base_url('assets/vendor/leaflet.markercluster/leaflet.markercluster.js') ?>"></script>
<script src="<?= base_url('assets/js/carte.js') ?>"></script>
<?= $this->endSection() ?>
