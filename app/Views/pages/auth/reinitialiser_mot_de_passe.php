<?php
/**
 * Page ouverte depuis le lien reçu par e-mail : /reinitialiser-mot-de-passe/{token}
 *
 * @var string $token Jeton de réinitialisation (Utilisateur.tokenVerification)
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-auth">
        <form class="lh-panel lh-auth-panel" method="post" action="<?= site_url('auth/reinitialiser-mot-de-passe') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc($token, 'attr') ?>">
            <h1 class="h2 fw-bolder mb-4">Nouveau mot de passe</h1>

            <?= component('formulaire/mots_de_passe', ['label' => 'Nouveau mot de passe']) ?>

            <?= component('bouton', ['label' => 'Enregistrer', 'type' => 'submit', 'block' => true]) ?>
            <div role="status"></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/authentification.js') ?>"></script>
<?= $this->endSection() ?>
