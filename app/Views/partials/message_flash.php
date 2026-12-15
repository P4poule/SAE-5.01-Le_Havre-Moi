<?php
/**
 * Message de confirmation affiché une seule fois après une redirection
 * (ex. redirect()->to(...)->with('message', 'Vous êtes déconnecté.')).
 */
$message = session('message');
?>
<?php if (! empty($message)): ?>
<div class="lh-flash">
    <div class="alert alert-dismissible fade show lh-alert mb-0" role="status">
        <i class="bi bi-check-circle" aria-hidden="true"></i>
        <span><?= esc($message) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer le message"></button>
    </div>
</div>
<?php endif ?>
