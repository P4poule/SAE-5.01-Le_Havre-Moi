<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-auth">
        <?php // Envoyé en AJAX par assets/js/authentification.js (erreurs attendues : { errors: { email: message } }) ?>
        <form class="lh-panel lh-auth-panel" method="post" action="<?= site_url('auth/motdepasseoublie') ?>" data-succes="oubli-succes">
            <?= csrf_field() ?>
            <h1 class="h2 fw-bolder mb-2">Mot de passe oublié</h1>
            <p class="text-muted-lh mb-4">Saisis l’adresse e-mail de ton compte : tu recevras un lien pour choisir un nouveau mot de passe.</p>

            <?= component('formulaire/champ', ['name' => 'email', 'label' => 'Adresse e-mail', 'type' => 'email', 'placeholder' => 'prenom.nom@etu.univ-lehavre.fr', 'required' => true, 'attrs' => ['autocomplete' => 'email', 'maxlength' => 255]]) ?>

            <?= component('bouton', ['label' => 'Recevoir un lien', 'type' => 'submit', 'block' => true]) ?>
            <div role="status"></div>

            <hr class="lh-divider">
            <p class="text-center small mb-0"><a href="<?= site_url('connexion') ?>" class="fw-bold text-decoration-none">Retour à la connexion</a></p>
        </form>

        <!-- Affiché à la place du formulaire une fois la demande envoyée -->
        <section class="lh-panel lh-auth-panel lh-auth-succes" id="oubli-succes" tabindex="-1" aria-labelledby="t-oubli-succes" hidden>
            <span class="lh-auth-succes-icone" aria-hidden="true"><i class="bi bi-envelope-check"></i></span>
            <h1 id="t-oubli-succes" class="h2 fw-bolder mb-2">Vérifie ta boîte e-mail</h1>
            <p class="text-muted-lh mb-1" data-message>Si cet e-mail existe, un lien de réinitialisation a été envoyé.</p>
            <p class="small text-muted-lh mb-4">Le lien est valable pour une durée limitée. Pense à regarder dans tes courriers indésirables.</p>
            <?= component('bouton', ['label' => 'Retour à la connexion', 'href' => site_url('connexion'), 'block' => true]) ?>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/authentification.js') ?>"></script>
<?= $this->endSection() ?>
