<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-auth">
        <form class="lh-panel lh-auth-panel" method="post" action="<?= site_url('auth/motdepasseoublie') ?>">
            <?= csrf_field() ?>
            <h1 class="h2 fw-bolder mb-4">Mot de passe oublié</h1>

            <?= component('formulaire/champ', ['name' => 'email', 'label' => 'Adresse e-mail', 'type' => 'email', 'placeholder' => 'prenom.nom@etu.univ-lehavre.fr', 'required' => true, 'attrs' => ['autocomplete' => 'email']]) ?>

            <?= component('bouton', ['label' => 'Recevoir un lien', 'type' => 'submit', 'block' => true]) ?>
            <div role="status"></div>

            <hr class="lh-divider">
            <p class="text-center small mb-0"><a href="<?= site_url('connexion') ?>" class="fw-bold text-decoration-none">Retour à la connexion</a></p>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/authentification.js') ?>"></script>
<?= $this->endSection() ?>
