<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/infos.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-infos">
        <header class="lh-infos-header">
            <h1 class="mb-1">Politique de confidentialité</h1>
            <p class="lh-lead mb-0">Ce que nous faisons de tes données personnelles, et comment garder la main dessus.</p>
        </header>
        <?= view('partials/politique_confidentialite', [], ['saveData' => false]) ?>
    </div>
</div>
<?= $this->endSection() ?>
