<?php
/**
 * Mon espace : informations personnelles, sécurité et suppression du compte.
 *
 * @var array $utilisateur Ligne de la table utilisateur
 */
$nom     = $utilisateur['nom'];
$role    = $utilisateur['niv_autor'] === 'administrateur' ? 'Administrateur' : 'Étudiant';
$inscrit = (new IntlDateFormatter('fr_FR', IntlDateFormatter::LONG, IntlDateFormatter::NONE))
    ->format(new DateTime($utilisateur['date_inscription']));
$verifie = $utilisateur['token_verification'] === null;

// Erreurs renvoyées par le contrôleur, uniquement pour le formulaire envoyé
$formulaire = session('formulaire');
$erreurs    = session('erreurs') ?? [];
$erreur     = static fn (string $form, string $champ): ?string => $formulaire === $form ? ($erreurs[$champ] ?? null) : null;
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-compte">
        <header class="mb-4 mb-lg-5">
            <h1 class="fw-bolder mb-1">Mon espace</h1>
            <p class="lh-lead mb-0">Gère ton profil, tes favoris et tes propositions.</p>
        </header>

        <div class="row g-4">
            <!-- Menu du compte -->
            <aside class="col-lg-3" aria-label="Mon compte">
                <div class="lh-panel lh-compte-menu">
                    <div class="lh-compte-user">
                        <span class="lh-avatar" aria-hidden="true"><?= esc(initiales($nom)) ?></span>
                        <div class="min-w-0">
                            <p class="fw-bold mb-0 text-truncate"><?= esc(nom_court($nom)) ?></p>
                            <p class="small text-muted-lh mb-0"><?= $role ?></p>
                        </div>
                    </div>
                    <form method="post" action="<?= site_url('auth/deconnexion') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="retour" value="/">
                        <button type="submit" class="lh-compte-lien lh-text-danger">
                            <i class="bi bi-box-arrow-left" aria-hidden="true"></i>Se déconnecter
                        </button>
                    </form>
                </div>
            </aside>

            <div class="col-lg-9 d-flex flex-column gap-4">
                <!-- Informations personnelles -->
                <section class="lh-panel p-4" aria-labelledby="t-infos">
                    <h2 id="t-infos" class="h3 fw-bold mb-3">Informations personnelles</h2>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="lh-avatar lh-avatar-lg" aria-hidden="true"><?= esc(initiales($nom)) ?></span>
                        <div>
                            <p class="fw-bold mb-0"><?= esc($nom) ?></p>
                            <p class="small text-muted-lh mb-0">Inscrit depuis le <?= esc($inscrit) ?></p>
                        </div>
                    </div>

                    <form method="post" action="<?= site_url('compte/profil') ?>">
                        <?= csrf_field() ?>
                        <div class="row gx-3">
                            <div class="col-md-6">
                                <?= component('formulaire/champ', ['name' => 'nom', 'label' => 'Nom d’utilisateur', 'value' => old('nom') ?? $nom, 'required' => true, 'error' => $erreur('profil', 'nom'), 'attrs' => ['autocomplete' => 'nickname', 'maxlength' => 100]]) ?>
                            </div>
                            <div class="col-md-6">
                                <?php // Adresse non modifiable : en lecture seule, elle est renvoyée telle quelle avec le formulaire ?>
                                <?= component('formulaire/champ', ['name' => 'mail', 'label' => 'Adresse e-mail', 'type' => 'email', 'value' => $utilisateur['mail'], 'error' => $erreur('profil', 'mail'), 'help' => 'L’adresse e-mail ne peut pas être modifiée.', 'attrs' => ['readonly' => true, 'autocomplete' => 'off']]) ?>
                            </div>
                        </div>
                        <p class="d-flex flex-wrap align-items-center gap-2 small text-muted-lh mb-3">
                            <?php if ($verifie): ?>
                            <span class="lh-badge lh-badge-free"><i class="bi bi-check2 me-1" aria-hidden="true"></i>E-mail vérifié</span> Ton adresse e-mail est confirmée.
                            <?php else: ?>
                            <span class="lh-badge lh-badge-promo">E-mail non vérifié</span> Consulte le lien reçu par e-mail pour confirmer ton adresse.
                            <?php endif ?>
                        </p>
                        <?= component('bouton', ['label' => 'Enregistrer les modifications', 'type' => 'submit']) ?>
                    </form>
                </section>

                <!-- Sécurité -->
                <section class="lh-panel p-4" aria-labelledby="t-securite">
                    <h2 id="t-securite" class="h3 fw-bold mb-3">Sécurité</h2>
                    <form method="post" action="<?= site_url('compte/mot-de-passe') ?>" class="lh-form-mdp">
                        <?= csrf_field() ?>
                        <div class="row gx-3">
                            <div class="col-md-4">
                                <?= component('formulaire/champ', ['name' => 'mot_de_passe_actuel', 'label' => 'Mot de passe actuel', 'type' => 'password', 'placeholder' => '••••••••••', 'required' => true, 'error' => $erreur('securite', 'mot_de_passe_actuel'), 'attrs' => ['autocomplete' => 'current-password']]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= component('formulaire/champ', ['name' => 'mot_de_passe', 'label' => 'Nouveau mot de passe', 'type' => 'password', 'placeholder' => '••••••••••', 'required' => true, 'error' => $erreur('securite', 'mot_de_passe'), 'help' => '8 caractères, dont une majuscule et un chiffre.', 'attrs' => ['autocomplete' => 'new-password', 'minlength' => 8, 'pattern' => '(?=.*[A-ZÀ-ÖØ-Þ])(?=.*[0-9]).{8,}']]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= component('formulaire/champ', ['name' => 'confirmation', 'label' => 'Confirmer', 'type' => 'password', 'placeholder' => '••••••••••', 'required' => true, 'error' => $erreur('securite', 'confirmation'), 'attrs' => ['autocomplete' => 'new-password']]) ?>
                            </div>
                        </div>
                        <?= component('bouton', ['label' => 'Modifier le mot de passe', 'type' => 'submit', 'variant' => 'secondary']) ?>
                    </form>
                </section>

                <!-- Suppression du compte (RGPD) -->
                <section class="lh-panel p-4" aria-labelledby="t-suppression">
                    <h2 id="t-suppression" class="h3 fw-bold lh-text-danger mb-2">Supprimer mon compte</h2>
                    <p class="text-muted-lh mb-3">Cette action est définitive : tes favoris, tes avis et tes publications seront supprimés.</p>
                    <button type="button" class="btn btn-outline-danger lh-btn-danger" data-bs-toggle="modal" data-bs-target="#modal-suppression">Supprimer mon compte</button>
                </section>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation de la suppression -->
<div class="modal fade" id="modal-suppression" tabindex="-1" aria-labelledby="t-modal-suppression" aria-hidden="true"<?= $formulaire === 'suppression' ? ' data-ouvrir' : '' ?>>
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= site_url('compte/supprimer') ?>">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h2 class="modal-title h3 fw-bold" id="t-modal-suppression">Supprimer mon compte ?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted-lh">Ton compte et toutes tes données seront supprimés définitivement. Saisis ton mot de passe pour confirmer.</p>
                <?= component('formulaire/champ', ['name' => 'mot_de_passe_suppression', 'label' => 'Mot de passe', 'type' => 'password', 'required' => true, 'error' => $erreur('suppression', 'mot_de_passe_suppression'), 'attrs' => ['autocomplete' => 'current-password']]) ?>
            </div>
            <div class="modal-footer">
                <?= component('bouton', ['label' => 'Annuler', 'variant' => 'secondary', 'attrs' => ['data-bs-dismiss' => 'modal']]) ?>
                <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/compte.js') ?>"></script>
<?= $this->endSection() ?>
