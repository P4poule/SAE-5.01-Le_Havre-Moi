<?php
/**
 * Barre de navigation.
 *
 * - Site public : le lien actif dépend de $activeNav (ex. 'accueil', 'activites').
 * - Espace admin : variante activée dès que $adminTab est défini
 *   (fond bleu, liens des onglets admin, retour au site dans le menu du profil).
 */
$adminTab ??= null;
$activeNav ??= null;
$isAdmin = $adminTab !== null;

if ($isAdmin) {
    $navLinks = [
        'tableau_de_bord' => ['Tableau de bord', site_url('admin')],
        'propositions'    => ['Propositions', site_url('admin/propositions')],
        'contenus'        => ['Gestion du contenu', site_url('admin/contenus')],
        'moderation'      => ['Modération', site_url('admin/moderation')],
        'utilisateurs'    => ['Utilisateurs', site_url('admin/utilisateurs')],
        'messages'        => ['Messages de contact', site_url('admin/messages')],
    ];
    $active = $adminTab;
} else {
    $navLinks = [
        'accueil'    => ['Accueil', site_url('/')],
        'activites'  => ['Activités', site_url('activites')],
        'carte'      => ['Carte', site_url('carte')],
        'evenements' => ['Événements', site_url('evenements')],
        'bons-plans' => ['Bons plans', site_url('bons-plans')],
        'communaute' => ['Communauté', site_url('communaute')],
        'contact'    => ['Contact', site_url('contact')],
    ];
    $active = $activeNav;
}
?>
<nav class="navbar <?= $isAdmin ? 'navbar-expand-xxl lh-navbar-admin' : 'navbar-expand-lg' ?> lh-navbar"<?= $isAdmin ? ' data-bs-theme="dark"' : '' ?> aria-label="<?= $isAdmin ? 'Navigation de l’administration' : 'Navigation principale' ?>">
    <div class="lh-container">
        <div class="navbar-brand">
            <?php if ($isAdmin): ?>
            <?= component('logo', ['variant' => 'light', 'href' => site_url('admin')]) ?>
            <span class="lh-navbar-admin-tag">Admin</span>
            <?php else: ?>
            <?= component('logo') ?>
            <?php endif ?>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#lh-nav" aria-controls="lh-nav" aria-expanded="false" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="lh-nav">
            <ul class="navbar-nav">
                <?php foreach ($navLinks as $key => [$label, $url]): ?>
                <li class="nav-item">
                    <a class="nav-link<?= $key === $active ? ' active' : '' ?>"<?= lh_lien($url, in_array($key, ['communaute', 'contact'], true)) ?><?= $key === $active ? ' aria-current="page"' : '' ?>><?= esc($label) ?></a>
                </li>
                <?php endforeach ?>
            </ul>
            <div class="lh-navbar-actions">
                <?php if (! $isAdmin): ?>
                <?= component('bouton_icone', ['icon' => 'interface/heart-nav', 'label' => 'Mes favoris', 'reserve' => true, 'href' => site_url('compte/favoris')]) ?>
                <?php endif ?>
                <?php if (session('connecte') === true): ?>
                <div class="dropdown" data-bs-theme="light">
                    <?= component('bouton', [
                        'label'   => nom_court((string) session('user_nom')),
                        'icon'    => 'interface/user',
                        'size'    => 'sm',
                        'variant' => $isAdmin ? 'sun' : 'primary',
                        'class'   => 'dropdown-toggle',
                        'attrs'   => ['data-bs-toggle' => 'dropdown', 'aria-expanded' => 'false'],
                    ]) ?>
                    <ul class="dropdown-menu dropdown-menu-end lh-dropdown">
                        <?php if ($isAdmin): ?>
                        <li><a class="dropdown-item" href="<?= site_url('/') ?>"><i class="bi bi-arrow-left-circle" aria-hidden="true"></i>Retour au site</a></li>
                        <?php else: ?>
                        <li><a class="dropdown-item" href="<?= site_url('compte') ?>"><i class="bi bi-person" aria-hidden="true"></i>Mon espace</a></li>
                        <?php if (session('user_role') === 'administrateur'): ?>
                        <li><a class="dropdown-item" href="<?= site_url('admin') ?>"><i class="bi bi-speedometer2" aria-hidden="true"></i>Administration</a></li>
                        <?php endif ?>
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
