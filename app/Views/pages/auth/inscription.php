<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-auth">
        <?php // Envoyé en AJAX par assets/js/authentification.js : les erreurs renvoyées ({ errors: { champ: message } }) s'affichent sous chaque champ ?>
        <form class="lh-panel lh-auth-panel lh-auth-panel-lg" method="post" action="<?= site_url('auth/inscription') ?>" data-succes="inscription-succes">
            <?= csrf_field() ?>
            <h1 class="h2 fw-bolder mb-4">Créer un compte</h1>

            <?= component('formulaire/champ', ['name' => 'pseudo', 'label' => 'Nom d’utilisateur', 'placeholder' => 'Sarah Croche', 'required' => true, 'attrs' => ['autocomplete' => 'nickname', 'maxlength' => 100]]) ?>
            <?= component('formulaire/champ', ['name' => 'courriel', 'label' => 'Adresse e-mail', 'type' => 'email', 'placeholder' => 'prenom.nom@etu.univ-lehavre.fr', 'required' => true, 'attrs' => ['autocomplete' => 'email', 'maxlength' => 255]]) ?>
            <?= component('formulaire/mots_de_passe') ?>

            <div class="mb-3">
                <?= component('formulaire/case_a_cocher', ['name' => 'conditions', 'label' => 'J’accepte la politique de confidentialité', 'required' => true]) ?>
            </div>

            <?= component('bouton', ['label' => 'Créer mon compte', 'type' => 'submit', 'block' => true]) ?>
            <div role="status"></div>

            <hr class="lh-divider">
            <p class="text-center small mb-0"><span class="text-muted-lh">Déjà inscrit ?</span> <a href="<?= site_url('connexion') ?>" class="fw-bold text-decoration-none">Se connecter</a></p>
        </form>

        <!-- Affiché à la place du formulaire une fois le compte créé -->
        <section class="lh-panel lh-auth-panel lh-auth-panel-lg lh-auth-succes" id="inscription-succes" tabindex="-1" aria-labelledby="t-inscription-succes" hidden>
            <span class="lh-auth-succes-icone" aria-hidden="true"><i class="bi bi-envelope-check"></i></span>
            <h1 id="t-inscription-succes" class="h2 fw-bolder mb-2">Vérifie ta boîte e-mail</h1>
            <p class="text-muted-lh mb-1" data-message>Compte créé. Vérifie ton adresse e-mail en cliquant sur le lien envoyé.</p>
            <p class="small text-muted-lh mb-4">Pense à regarder dans tes courriers indésirables.</p>
            <?= component('bouton', ['label' => 'Aller à la connexion', 'href' => site_url('connexion'), 'block' => true]) ?>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/authentification.js') ?>"></script>
<?= $this->endSection() ?>
