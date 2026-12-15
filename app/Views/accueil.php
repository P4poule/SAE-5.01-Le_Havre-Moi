<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>
<body>
    <h1>Bienvenue <?= esc(session()->get('user_nom')) ?> 👋</h1>
    <p>Tu es connecté avec : <?= esc(session()->get('user_email')) ?></p>

    <a href="<?= base_url('/auth/deconnexion') ?>">Se déconnecter</a>
</body>
</html>