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
                    <?= component('formulaire/case_a_cocher', ['name' => 'conditions', 'label' => 'J’accepte la politique de confidentialité', 'required' => true]) ?>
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
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/inscription.js') ?>"></script>
<script src="<?= base_url('assets/js/authentification.js') ?>"></script>
<?= $this->endSection() ?>
