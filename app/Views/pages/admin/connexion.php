<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-auth">
        <form class="lh-panel lh-auth-panel" method="post">
            <?= csrf_field() ?>
            <h1 class="h2 fw-bolder mb-4">Espace administrateur</h1>

            <?= component('formulaire/champ', ['name' => 'courriel', 'label' => 'Adresse e-mail', 'type' => 'email', 'required' => true, 'attrs' => ['autocomplete' => 'username']]) ?>
            <?= component('formulaire/champ', ['name' => 'mot_de_passe', 'label' => 'Mot de passe', 'type' => 'password', 'placeholder' => '••••••••••', 'required' => true, 'attrs' => ['autocomplete' => 'current-password']]) ?>

            <?= component('bouton', ['label' => 'Se connecter', 'type' => 'submit', 'block' => true]) ?>
            <div role="status"></div>

            <hr class="lh-divider">
            <p class="text-center small mb-0"><a href="<?= site_url('/') ?>" class="fw-bold text-decoration-none">Retour au site</a></p>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/authentification.js') ?>"></script>
<?= $this->endSection() ?>
