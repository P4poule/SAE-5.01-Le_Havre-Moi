<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-auth">
        <form class="lh-panel lh-auth-panel lh-auth-panel-lg" method="post">
            <?= csrf_field() ?>
            <h1 class="h2 fw-bolder mb-4">Créer un compte</h1>

            <?= component('formulaire/champ', ['name' => 'pseudo', 'label' => 'Nom d’utilisateur', 'placeholder' => 'Ex. : Jules B.', 'required' => true, 'attrs' => ['autocomplete' => 'nickname']]) ?>
            <?= component('formulaire/champ', ['name' => 'courriel', 'label' => 'Adresse e-mail', 'type' => 'email', 'placeholder' => 'prenom.nom@etu.univ-lehavre.fr', 'required' => true, 'attrs' => ['autocomplete' => 'email']]) ?>
            <?= component('formulaire/mots_de_passe') ?>

            <div class="mb-3">
                <?= component('formulaire/case_a_cocher', ['name' => 'conditions', 'label' => 'J’accepte la politique de confidentialité', 'required' => true]) ?>
            </div>

            <?= component('bouton', ['label' => 'Créer mon compte', 'type' => 'submit', 'block' => true]) ?>
            <div role="status"></div>

            <hr class="lh-divider">
            <p class="text-center small mb-0"><span class="text-muted-lh">Déjà inscrit ?</span> <a href="<?= site_url('connexion') ?>" class="fw-bold text-decoration-none">Se connecter</a></p>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/authentification.js') ?>"></script>
<?= $this->endSection() ?>
