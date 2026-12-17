<?php
/**
 * Menu latéral de « Mon espace ». Nom et rôle lus dans la session.
 *
 * @var string $compteActif 'profil' | 'favoris' | 'propositions' | 'discussions'
 */
$nom   = (string) session('user_nom');
$role  = session('user_role') === 'administrateur' ? 'Administrateur' : 'Étudiant';
$liens = [
    'profil'       => ['Mon profil', 'bi-person', site_url('compte')],
    'favoris'      => ['Mes favoris', 'bi-heart', site_url('compte/favoris')],
    'propositions' => ['Mes propositions', 'bi-send', site_url('compte/propositions')],
    'discussions'  => ['Mes discussions', 'bi-chat-square', site_url('forum')], // pas encore de page dédiée
];
$compteActif ??= null;
?>
<aside class="col-lg-3" aria-label="Mon compte">
    <div class="lh-panel lh-compte-menu">
        <div class="lh-compte-user">
            <span class="lh-avatar" aria-hidden="true"><?= esc(initiales($nom)) ?></span>
            <div class="min-w-0">
                <p class="fw-bold mb-0 text-truncate"><?= esc(nom_court($nom)) ?></p>
                <p class="small text-muted-lh mb-0"><?= $role ?></p>
            </div>
        </div>
        <nav aria-label="Sections de mon espace">
            <?php foreach ($liens as $cle => [$label, $icone, $href]): ?>
            <a class="lh-compte-lien<?= $cle === $compteActif ? ' active' : '' ?>" href="<?= esc($href, 'attr') ?>"<?= $cle === $compteActif ? ' aria-current="page"' : '' ?>>
                <i class="bi <?= $icone ?>" aria-hidden="true"></i><?= esc($label) ?>
            </a>
            <?php endforeach ?>
        </nav>
        <form method="post" action="<?= site_url('auth/deconnexion') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="retour" value="/">
            <button type="submit" class="lh-compte-lien lh-text-danger">
                <i class="bi bi-box-arrow-left" aria-hidden="true"></i>Se déconnecter
            </button>
        </form>
    </div>
</aside>
