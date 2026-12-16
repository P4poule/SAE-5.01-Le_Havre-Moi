<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-auth">
        <form class="lh-panel lh-auth-panel" method="post" action="<?= site_url('auth/connexion') ?>" data-redirection="<?= esc(site_url($retour), 'attr') ?>">
            <?= csrf_field() ?>
            <h1 class="h2 fw-bolder mb-4">Bon retour parmi nous !</h1>

            <?= component('formulaire/champ', ['name' => 'email', 'label' => 'Adresse e-mail', 'type' => 'email', 'placeholder' => 'prenom.nom@etu.univ-lehavre.fr', 'required' => true, 'attrs' => ['autocomplete' => 'username']]) ?>
            <?= component('formulaire/champ', ['name' => 'password', 'label' => 'Mot de passe', 'type' => 'password', 'placeholder' => '••••••••••', 'required' => true, 'attrs' => ['autocomplete' => 'current-password']]) ?>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <?= component('formulaire/case_a_cocher', ['name' => 'souvenir', 'label' => 'Se souvenir de moi']) ?>
                <a href="<?= site_url('mot-de-passe-oublie') ?>" class="fw-semibold small text-decoration-none">Mot de passe oublié ?</a>
            </div>

            <?= component('bouton', ['label' => 'Se connecter', 'type' => 'submit', 'block' => true]) ?>
            <div role="status"></div>

            <hr class="lh-divider">
            <p class="text-center small mb-0"><span class="text-muted-lh">Pas encore de compte ?</span> <a href="<?= site_url('inscription') ?>" class="fw-bold text-decoration-none">Créer un compte</a></p>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/authentification.js') ?>"></script>
<?= $this->endSection() ?>
