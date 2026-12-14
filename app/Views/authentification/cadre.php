<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> · Le Havre &amp; Moi</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/css/authentification.css') ?>">
    <script defer src="<?= base_url('assets/js/authentification.js') ?>"></script>
</head>
<body>
    <header>
        <div class="conteneur">
            <a class="marque" href="<?= site_url('/') ?>">Le Havre &amp; Moi</a>
            <a href="<?= site_url('connexion') ?>">Se connecter</a>
        </div>
    </header>
    <main id="contenu">
        <div class="conteneur authentification">
            <h1><?= esc($title) ?></h1>
            <p class="introduction"><?= esc($description) ?></p>
            <?= $this->renderSection('formulaires') ?>
        </div>
    </main>
    <footer>
        <div class="conteneur">© 2026 Le Havre &amp; Moi · Projet SAÉ 5.01 · IUT du Havre</div>
    </footer>
</body>
</html>
