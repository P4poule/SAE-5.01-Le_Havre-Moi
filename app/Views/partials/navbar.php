<?php
/**
 * Barre de navigation. Le lien actif dépend de $activeNav (ex. 'accueil', 'activites').
 */
$navLinks = [
    'accueil'    => ['Accueil', site_url('/')],
    'activites'  => ['Activités', site_url('activites')],
    'carte'      => ['Carte', site_url('carte')],
    'evenements' => ['Événements', site_url('evenements')],
    'bons-plans' => ['Bons plans', site_url('bons-plans')],
    'communaute' => ['Communauté', site_url('communaute')],
    'contact'    => ['Contact', site_url('contact')],
];
$activeNav ??= null;
?>
<nav class="navbar navbar-expand-lg lh-navbar" aria-label="Navigation principale">
    <div class="lh-container">
        <div class="navbar-brand"><?= component('logo') ?></div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#lh-nav" aria-controls="lh-nav" aria-expanded="false" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="lh-nav">
            <ul class="navbar-nav">
                <?php foreach ($navLinks as $key => [$label, $url]): ?>
                <li class="nav-item">
                    <a class="nav-link<?= $key === $activeNav ? ' active' : '' ?>" href="<?= esc($url, 'attr') ?>"<?= $key === $activeNav ? ' aria-current="page"' : '' ?>><?= esc($label) ?></a>
                </li>
                <?php endforeach ?>
            </ul>
            <div class="lh-navbar-actions">
                <?= component('bouton_icone', ['icon' => 'interface/heart-nav', 'label' => 'Mes favoris', 'href' => site_url('compte/favoris')]) ?>
                <?php if (session('connecte') === true): ?>
                <div class="dropdown">
                    <?= component('bouton', [
                        'label' => nom_court((string) session('user_nom')),
                        'icon'  => 'interface/user',
                        'size'  => 'sm',
                        'class' => 'dropdown-toggle',
                        'attrs' => ['data-bs-toggle' => 'dropdown', 'aria-expanded' => 'false'],
                    ]) ?>
                    <ul class="dropdown-menu dropdown-menu-end lh-dropdown">
                        <li><a class="dropdown-item" href="<?= site_url('compte') ?>"><i class="bi bi-person" aria-hidden="true"></i>Mon espace</a></li>
                        <?php if (session('user_role') === 'administrateur'): ?>
                        <li><a class="dropdown-item" href="<?= site_url('admin') ?>"><i class="bi bi-speedometer2" aria-hidden="true"></i>Administration</a></li>
                        <?php endif ?>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="post" action="<?= site_url('auth/deconnexion') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="retour" value="/">
                                <button type="submit" class="dropdown-item lh-text-danger"><i class="bi bi-box-arrow-left" aria-hidden="true"></i>Se déconnecter</button>
                            </form>
                        </li>
                    </ul>
                </div>
                <?php else: ?>
                <?= component('bouton', ['label' => 'Se connecter', 'icon' => 'interface/user', 'size' => 'sm', 'href' => site_url('connexion')]) ?>
                <?php endif ?>
            </div>
        </div>
    </div>
</nav>
