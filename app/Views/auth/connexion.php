<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>
    <h1>Connexion</h1>

    <?php if (session()->getFlashdata('erreur')): ?>
        <p style="color:red"><?= session()->getFlashdata('erreur') ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('succes')): ?>
        <p style="color:green"><?= session()->getFlashdata('succes') ?></p>
    <?php endif; ?>

    <?php if (isset($validation) && $validation->getErrors()): ?>
        <ul style="color:red">
            <?php foreach ($validation->getErrors() as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= base_url('/auth/connexion') ?>">
        <?= csrf_field() ?>

        <label>Email</label>
        <input type="email" name="email"
               value="<?= esc($email ?? old('email')) ?>" required>
        <br>

        <label>Mot de passe</label>
        <input type="password" name="password" required>
        <br>

        <button type="submit">Se connecter</button>
    </form>

    <p>
        <a href="<?= base_url('/auth/motdepasseoublie') ?>">Mot de passe oublié ?</a>
    </p>
</body>
</html>