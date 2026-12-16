<?php
/**
 * Page ouverte depuis le lien reçu par e-mail : /reinitialiser-mot-de-passe/{token}
 *
 * Le formulaire est envoyé en AJAX (assets/js/authentification.js) vers POST auth/reinitialiser-mot-de-passe,
 * avec les champs token, mot_de_passe et confirmation. Réponses attendues du back-end :
 *  - 200 { message }                                   → bloc de succès (ou { redirect } pour changer de page)
 *  - 422 { message, errors: { mot_de_passe, confirmation } } → erreurs sous les champs
 *  - 400/410 { message }                               → lien invalide ou expiré (message sous le bouton)
 *
 * @var string $token Jeton de réinitialisation reçu dans le lien
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-auth">
        <form class="lh-panel lh-auth-panel" method="post" action="<?= site_url('auth/reinitialiser-mot-de-passe') ?>" data-succes="reinitialisation-succes">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc($token, 'attr') ?>">
            <h1 class="h2 fw-bolder mb-2">Nouveau mot de passe</h1>
            <p class="text-muted-lh mb-4">Choisis le nouveau mot de passe de ton compte.</p>

            <?= component('formulaire/mots_de_passe', ['label' => 'Nouveau mot de passe']) ?>

            <?= component('bouton', ['label' => 'Enregistrer', 'type' => 'submit', 'block' => true]) ?>
            <div role="status"></div>

            <hr class="lh-divider">
            <p class="text-center small mb-0"><span class="text-muted-lh">Lien expiré ?</span> <a href="<?= site_url('mot-de-passe-oublie') ?>" class="fw-bold text-decoration-none">Demander un nouveau lien</a></p>
        </form>

        <!-- Affiché à la place du formulaire une fois le mot de passe enregistré -->
        <section class="lh-panel lh-auth-panel lh-auth-succes" id="reinitialisation-succes" tabindex="-1" aria-labelledby="t-reinitialisation-succes" hidden>
            <span class="lh-auth-succes-icone" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
            <h1 id="t-reinitialisation-succes" class="h2 fw-bolder mb-2">Mot de passe modifié</h1>
            <p class="text-muted-lh mb-4" data-message>Ton mot de passe a été modifié. Tu peux maintenant te connecter.</p>
            <?= component('bouton', ['label' => 'Se connecter', 'href' => site_url('connexion'), 'block' => true]) ?>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/authentification.js') ?>"></script>
<?= $this->endSection() ?>
