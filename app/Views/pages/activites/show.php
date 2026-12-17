<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $activite = (require __DIR__ . '/demo.php')[$id] ?? null; ?>
<div class="bg-lh flex-grow-1 py-5">
    <div class="lh-container">
        <a href="<?= site_url('activites') ?>" class="d-inline-block mb-4">← Toutes les activités</a>
        <?php if ($activite): ?>
            <article class="row g-0 bg-white rounded-4 overflow-hidden shadow-sm">
                <div class="col-md-5">
                    <img class="w-100 h-100 object-fit-cover" src="<?= esc($activite['image'], 'attr') ?>" alt="">
                </div>
                <div class="col-md-7 p-4 p-lg-5">
                    <?= component('badge', ['label' => $activite['categories'][0]]) ?>
                    <h1 class="my-3"><?= esc($activite['nom']) ?></h1>
                    <dl class="row mb-0">
                        <?php foreach ([
                            'Adresse' => $activite['adresse'],
                            'Horaires' => $activite['text_horaire'],
                            'Tarif' => $activite['tarif'],
                            'Transports' => $activite['acces_transport'] ?? 'Non renseignés',
                            'Accès PMR' => ! empty($activite['acces_pmr']) ? 'Oui' : 'Non renseigné',
                        ] as $libelle => $valeur): ?>
                            <dt class="col-sm-4"><?= esc($libelle) ?></dt>
                            <dd class="col-sm-8"><?= esc($valeur) ?></dd>
                        <?php endforeach ?>
                    </dl>
                </div>
            </article>
        <?php else: ?>
            <h1>Activité introuvable</h1>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
