<?php
/**
 * Message affiché une seule fois après une redirection : confirmation (« message » ou « success ») ou erreur (« error »)
 * (ex. redirect()->to(...)->with('message', 'Vous êtes déconnecté.')).
 */
$erreurFlash = session('error');
$message     = $erreurFlash ?: (session('message') ?: session('success'));
?>
<?php if (! empty($message)): ?>
<div class="lh-flash">
    <div class="alert alert-dismissible fade show lh-alert mb-0" role="<?= $erreurFlash ? 'alert' : 'status' ?>">
        <i class="bi <?= $erreurFlash ? 'bi-exclamation-circle lh-text-danger' : 'bi-check-circle' ?>" aria-hidden="true"></i>
        <span><?= esc($message) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer le message"></button>
    </div>
</div>
<?php endif ?>
