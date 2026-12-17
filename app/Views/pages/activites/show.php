<?php
/**
 * Fiche d'une activité.
 *
 * @var array $activite Ligne de ActiviteModele::fiche()
 */
$pmr = in_array($activite['acces_pmr'] ?? null, [true, 1, '1', 't', 'true'], true);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1 py-5">
    <div class="lh-container">
        <a href="<?= site_url('activites') ?>" class="d-inline-block mb-4">← Toutes les activités</a>
        <article class="row g-0 bg-white rounded-4 overflow-hidden shadow-sm">
            <div class="col-md-5">
                <img class="w-100 h-100 object-fit-cover" src="<?= esc($activite['image'], 'attr') ?>" alt="">
            </div>
            <div class="col-md-7 p-4 p-lg-5">
                <?php foreach ($activite['categories'] as $categorie): ?>
                    <?= component('badge', ['label' => $categorie]) ?>
                <?php endforeach ?>
                <h1 class="my-3"><?= esc($activite['nom']) ?></h1>
                <?php if (! empty($activite['description'])): ?>
                    <p class="mb-4"><?= esc($activite['description']) ?></p>
                <?php endif ?>
                <dl class="row mb-0">
                    <?php foreach ([
                        'Adresse'    => $activite['adresse'] ?: 'Non renseignée',
                        'Horaires'   => $activite['text_horaire'] ?: 'Non renseignés',
                        'Tarif'      => $activite['tarif'],
                        'Note'       => $activite['note'] !== null ? number_format($activite['note'], 1, ',', '') . ' / 5' : 'Pas encore d’avis',
                        'Transports' => $activite['acces_transport'] ?: 'Non renseignés',
                        'Accès PMR'  => $pmr ? 'Oui' : 'Non renseigné',
                    ] as $libelle => $valeur): ?>
                        <dt class="col-sm-4"><?= esc($libelle) ?></dt>
                        <dd class="col-sm-8"><?= esc($valeur) ?></dd>
                    <?php endforeach ?>
                </dl>
            </div>
        </article>
    </div>
</div>
<?= $this->endSection() ?>
