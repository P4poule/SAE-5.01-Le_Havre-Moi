<?= $this->extend('authentification/cadre') ?>
<?= $this->section('formulaires') ?>
<form class="panneau inscription" method="post">
    <h2>Inscription</h2>
    <p class="introduction">Les champs marqués d’un * sont obligatoires.</p>

    <label class="champ">
        Nom d’utilisateur *
        <input type="text" name="pseudo" autocomplete="nickname" required
               placeholder="Ex. : Jules B.">
    </label>
    <label class="champ">
        Adresse e-mail *
        <input type="email" name="courriel" autocomplete="email" required
               placeholder="prenom.nom@etu.univ-lehavre.fr">
    </label>
    <?= view('authentification/mots_de_passe', ['libelle' => 'Mot de passe *', 'asterisque' => ' *']) ?>

    <label class="case conditions">
        <input type="checkbox" name="conditions" required>
        <span>J’accepte les conditions d’utilisation et la politique de confidentialité (RGPD). *</span>
    </label>
    <button type="submit">Créer mon compte</button>
    <div role="status"></div>
    <p class="information"><span aria-hidden="true">✉</span>Après inscription, tu recevras un e-mail de vérification. Clique sur le lien (valable 24 h) pour activer ton compte.</p>
    <p class="renvoi">Déjà inscrit ? <a href="<?= site_url('connexion') ?>">Se connecter</a></p>
</form>
<?= $this->endSection() ?>
