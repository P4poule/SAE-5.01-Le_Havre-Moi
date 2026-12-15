<?= $this->extend('authentification/cadre') ?>
<?= $this->section('formulaires') ?>
<div class="etapes">
    <form class="panneau" method="post">
        <span class="etiquette">Étape 1 · Demande</span>
        <h2>Réinitialiser le mot de passe</h2>
        <p class="introduction">Indique l’adresse e-mail de ton compte. Si elle existe, tu recevras un lien de réinitialisation.</p>
        <label class="champ">
            Adresse e-mail
            <input type="email" name="courriel" autocomplete="email" required
                   placeholder="prenom.nom@etu.univ-lehavre.fr">
        </label>
        <button type="submit">Envoyer le lien</button>
        <a class="retour" href="<?= site_url('connexion') ?>">← Retour à la connexion</a>
        <p class="information rappel">✓ Pense à vérifier tes spams après l’envoi.</p>
        <div role="status"></div>
    </form>

    <form class="panneau" method="post">
        <span class="etiquette reception">Étape 2 · Depuis le lien reçu</span>
        <h2>Choisis un nouveau mot de passe</h2>
        <p class="introduction">Ce lien est valable 1 heure et ne peut être utilisé qu’une seule fois.</p>
        <?= view('authentification/mots_de_passe', ['libelle' => 'Nouveau mot de passe']) ?>
        <button type="submit">Enregistrer le nouveau mot de passe</button>
        <div role="status"></div>
    </form>
</div>
<?= $this->endSection() ?>
