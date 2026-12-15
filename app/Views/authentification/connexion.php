<?= $this->extend('authentification/cadre') ?>
<?= $this->section('formulaires') ?>
<form class="panneau connexion" method="post">
    <h2>Bon retour parmi nous !</h2>
    <p class="introduction">Connecte-toi avec ton adresse e-mail.</p>

    <label class="champ">
        Adresse e-mail
        <input type="email" name="courriel" autocomplete="username" required
               placeholder="prenom.nom@etu.univ-lehavre.fr">
    </label>
    <label class="champ">
        Mot de passe
        <input type="password" name="mot_de_passe" autocomplete="current-password" required
               placeholder="••••••••••">
    </label>

    <div class="options">
        <label class="case"><input type="checkbox" name="souvenir"> Se souvenir de moi</label>
        <a href="<?= site_url('mot-de-passe-oublie') ?>">Mot de passe oublié ?</a>
    </div>
    <button type="submit">Se connecter</button>
    <div role="status"></div>

    <p class="renvoi separation">Pas encore de compte ? <a href="<?= site_url('inscription') ?>">Créer un compte</a></p>
    <p class="renvoi administrateur">Membre de l’équipe ? <a href="<?= site_url('admin/connexion') ?>">Connexion administrateur</a></p>
</form>
<?= $this->endSection() ?>
