<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
</head>
<body>
    <h1>Mot de passe oublié</h1>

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

    <form method="post" action="<?= base_url('/auth/motdepasseoublie') ?>">
        <?= csrf_field() ?>

        <label>Email</label>
        <input type="email" name="email"
               value="<?= esc($email ?? old('email')) ?>" required>
        <br>

        <button type="submit">Envoyer</button>
    </form>

    <p><a href="<?= base_url('/auth/connexion') ?>">Retour à la connexion</a></p>
</body>
</html>