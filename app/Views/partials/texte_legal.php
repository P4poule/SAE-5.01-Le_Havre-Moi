<?php
/**
 * Texte légal découpé en sections (mentions légales, accessibilité, confidentialité).
 * À rendre avec view('partials/texte_legal', [...], ['saveData' => false]).
 *
 * @var list<array> $sections ['id', 'title', 'html' (contenu HTML de confiance)]
 * @var bool        $sommaire Affiche le sommaire « Sur cette page » à gauche (défaut true)
 * @var string      $niveau   Balise des titres : 'h2' (défaut) | 'h3' (dans une fenêtre modale)
 */
$sommaire ??= true;
$h = ($niveau ?? 'h2') === 'h3' ? 'h3' : 'h2';
?>
<div class="<?= $sommaire ? 'lh-legal-layout' : '' ?>">
    <?php if ($sommaire): ?>
    <nav class="lh-panel lh-legal-sommaire" id="sommaire" aria-label="Sur cette page">
        <p class="lh-legal-sommaire-titre">Sur cette page</p>
        <ul class="nav flex-column">
            <?php foreach ($sections as $section): ?>
            <li><a class="nav-link" href="#<?= esc($section['id'], 'attr') ?>"><?= esc($section['title']) ?></a></li>
            <?php endforeach ?>
        </ul>
    </nav>
    <?php endif ?>

    <div class="<?= $sommaire ? 'lh-panel lh-infos-panel ' : '' ?>lh-legal">
        <?php foreach ($sections as $section): ?>
        <section id="<?= esc($section['id'], 'attr') ?>" aria-labelledby="<?= esc($section['id'], 'attr') ?>-titre">
            <<?= $h ?> id="<?= esc($section['id'], 'attr') ?>-titre"><?= esc($section['title']) ?></<?= $h ?>>
            <?= $section['html'] ?>
        </section>
        <?php endforeach ?>
    </div>
</div>
