<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/vendor/leaflet/leaflet.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/carte.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-lh py-5">
    <div class="lh-container">
        <h1>Carte interactive</h1>
        <p class="lh-lead mt-1 mb-4">Explore Le Havre en un coup d’œil.</p>

        <div class="carte-grille">
            <section class="carte-panneau carte-filtres p-4">
                <h2 class="h3">
                    <i class="bi bi-filter text-primary me-1" aria-hidden="true"></i>
                    Filtres
                </h2>
            </section>

            <section class="carte-zone" aria-label="Carte interactive du Havre">
                <div id="carte" aria-label="Plan du Havre"></div>
                <div class="carte-commandes d-flex flex-column gap-2" role="group" aria-label="Commandes de la carte">
                    <?php foreach (['agrandir' => 'Zoom avant', 'reduire' => 'Zoom arrière', 'recentrer' => 'Recentrer sur Le Havre'] as $action => $libelle): ?>
                        <?= component('bouton_icone', [
                            'icon'  => 'interface/' . $action,
                            'label' => $libelle,
                            'attrs' => ['data-carte' => $action, 'title' => $libelle, 'aria-controls' => 'carte'],
                        ]) ?>
                    <?php endforeach ?>
                </div>
            </section>

            <section class="carte-proximite d-flex flex-column">
                <h2 class="h3 mb-2">À proximité</h2>
                <div class="carte-panneau flex-grow-1"></div>
            </section>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/leaflet/leaflet.js') ?>"></script>
<script src="<?= base_url('assets/js/carte.js') ?>"></script>
<?= $this->endSection() ?>
