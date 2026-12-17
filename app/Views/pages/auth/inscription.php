<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-auth">
        <?php // Envoyé en AJAX par assets/js/authentification.js : les erreurs renvoyées ({ errors: { champ: message } }) s'affichent sous chaque champ ?>
        <form class="lh-panel lh-auth-panel lh-auth-panel-lg" method="post" action="<?= site_url('auth/inscription') ?>" data-succes="inscription-succes">
            <?= csrf_field() ?>
            <h1 class="h2 fw-bolder mb-4">Créer un compte</h1>

            <?php // Envoyés au back-end, remplis par assets/js/inscription.js : pseudo = « Prénom Nom », courriel = identifiant + domaine ?>
            <input type="hidden" name="pseudo">
            <input type="hidden" name="courriel">

            <?php // Étape 1 : identité de l'étudiant ?>
            <div class="row g-0 gx-sm-3">
                <div class="col-sm-6">
                    <?= component('formulaire/champ', ['name' => 'prenom', 'label' => 'Prénom', 'placeholder' => 'Sarah', 'required' => true, 'attrs' => ['autocomplete' => 'given-name', 'maxlength' => 50]]) ?>
                </div>
                <div class="col-sm-6">
                    <?= component('formulaire/champ', ['name' => 'nom', 'label' => 'Nom', 'placeholder' => 'Croche', 'required' => true, 'attrs' => ['autocomplete' => 'family-name', 'maxlength' => 50, 'data-erreurs-de' => 'pseudo']]) ?>
                </div>
            </div>
            <?= component('bouton', ['label' => 'Continuer', 'block' => true, 'attrs' => ['id' => 'inscription-continuer', 'aria-controls' => 'inscription-etape-2']]) ?>

            <?php // Étape 2 : adresse universitaire pré-remplie à partir du prénom et du nom, puis mot de passe ?>
            <div id="inscription-etape-2" hidden>
                <?= component('formulaire/champ', [
                    'name'   => 'identifiant',
                    'label'  => 'Adresse e-mail universitaire',
                    'suffix' => '@etu.univ-lehavre.fr',
                    'attrs'  => [
                        'required'        => true,
                        'maxlength'       => 64,
                        'pattern'         => '[A-Za-z0-9._\-]+',
                        'title'           => 'Lettres sans accent, chiffres, points et tirets uniquement.',
                        'autocomplete'    => 'off',
                        'autocapitalize'  => 'none',
                        'spellcheck'      => 'false',
                        'data-erreurs-de' => 'courriel',
                    ],
                ]) ?>
                <?= component('formulaire/mots_de_passe') ?>

                <div class="mb-3">
                    <?php // Le lien ouvre la politique dans une fenêtre (le formulaire reste rempli) ; sans JavaScript, il ouvre la page ?>
                    <?= component('formulaire/case_a_cocher', [
                        'name'      => 'conditions',
                        'required'  => true,
                        'labelHtml' => 'J’ai lu et j’accepte la <a href="' . site_url('confidentialite') . '" target="_blank" data-bs-toggle="modal" data-bs-target="#modal-confidentialite">politique de confidentialité</a>',
                        'help'      => 'Tes données servent uniquement au fonctionnement du site. Tu peux les modifier ou les supprimer à tout moment depuis Mon espace.',
                    ]) ?>
                </div>

                <?= component('bouton', ['label' => 'Créer mon compte', 'type' => 'submit', 'block' => true]) ?>
            </div>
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

<!-- Politique de confidentialité, consultable sans quitter le formulaire -->
<div class="modal fade" id="modal-confidentialite" tabindex="-1" aria-labelledby="t-modal-confidentialite" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h3 fw-bold" id="t-modal-confidentialite">Politique de confidentialité</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <?= view('partials/politique_confidentialite', ['niveau' => 'h3', 'sommaire' => false], ['saveData' => false]) ?>
            </div>
            <div class="modal-footer">
                <?= component('bouton', ['label' => 'Fermer', 'variant' => 'secondary', 'size' => 'sm', 'attrs' => ['data-bs-dismiss' => 'modal']]) ?>
                <?= component('bouton', ['label' => 'J’accepte', 'size' => 'sm', 'attrs' => ['data-bs-dismiss' => 'modal', 'data-accepter-conditions' => true]]) ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/infos.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/inscription.js') ?>"></script>
<script src="<?= base_url('assets/js/authentification.js') ?>"></script>
<?= $this->endSection() ?>
