<?php
/**
 * Onglets de l'espace d'administration. L'onglet actif dépend de $adminTab.
 */
$onglets = [
    'tableau_de_bord' => ['Tableau de bord', site_url('admin')],
    'propositions'    => ['Propositions', site_url('admin/propositions')],
    'contenus'        => ['Gestion du contenu', site_url('admin/contenus')],
    'moderation'      => ['Modération', site_url('admin/moderation')],
    'utilisateurs'    => ['Utilisateurs', site_url('admin/utilisateurs')],
    'messages'        => ['Messages de contact', site_url('admin/messages')],
];
$adminTab ??= null;
?>
<div class="bg-lh border-bottom">
    <div class="lh-container">
        <ul class="nav nav-underline py-2" aria-label="Administration">
            <?php foreach ($onglets as $key => [$label, $url]): ?>
            <li class="nav-item">
                <a class="nav-link<?= $key === $adminTab ? ' active' : '' ?>" href="<?= esc($url, 'attr') ?>"<?= $key === $adminTab ? ' aria-current="page"' : '' ?>><?= esc($label) ?></a>
            </li>
            <?php endforeach ?>
        </ul>
    </div>
</div>
