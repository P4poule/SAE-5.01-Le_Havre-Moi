<?php
/**
 * Élément du fil de la communauté : publication validée, post du forum, avis ou discussion générale.
 * Seuls author et action sont obligatoires ; chaque bloc s'affiche si sa donnée est renseignée.
 *
 * @var string      $type     'publication' | 'forum' | 'avis' | 'discussion' (sert au filtre du fil)
 * @var string      $author   Nom court (ex. 'Sarah M.')
 * @var string      $action   Ce qu'a fait l'auteur (ex. 'a proposé une activité')
 * @var string|null $meta     Ligne sous le nom (ex. 'BUT GEA · il y a 1 h')
 * @var string      $avatar   Couleur de l'avatar : 'blue' (défaut) | 'sun'
 * @var array|null  $badge    [libellé, variante du composant badge] affiché en haut à droite
 * @var array|null  $headerAction Paramètres du composant bouton affiché en haut à droite, à la place du badge
 * @var array|null  $link     ['label' => 'Bon plan', 'text' => 'lié à « … »'] : contenu auquel le post est rattaché
 * @var string|null $subject  Titre du post (pas « title » : la vue de la page partage déjà $title avec les composants)
 * @var string|null $text
 * @var int|null    $rating   Note sur 5 (avis)
 * @var array|null  $reply    ['author', 'label' (badge facultatif), 'text'] : réponse mise en avant
 * @var array|null  $linked   ['image', 'title', 'tags' (libellés), 'meta' (texte), 'place', 'date', 'href'] : fiche liée
 * @var array|null  $stats    ['reactions' => int, 'replies' => int]
 * @var list<array> $actions  Boutons du bas : paramètres du composant bouton (variant 'secondary' par défaut)
 */
$avatarClass = ($avatar ?? 'blue') === 'sun' ? 'lh-avatar-sun' : 'lh-avatar-blue';
$pluriel     = static fn (int $n, string $mot): string => $n . ' ' . $mot . ($n > 1 ? 's' : '');
?>
<article class="lh-panel lh-post" data-type="<?= esc($type ?? 'discussion', 'attr') ?>">
    <header class="lh-post-header">
        <span class="lh-avatar <?= $avatarClass ?>" aria-hidden="true"><?= esc(mb_substr($author, 0, 1)) ?></span>
        <div class="lh-post-author">
            <p class="mb-0"><strong><?= esc($author) ?></strong> <?= esc($action) ?></p>
            <?php if (! empty($meta)): ?><p class="lh-post-meta mb-0"><?= esc($meta) ?></p><?php endif ?>
        </div>
        <?php if (! empty($headerAction)): ?>
        <?= component('bouton', $headerAction + ['variant' => 'secondary', 'size' => 'sm', 'href' => null]) ?>
        <?php elseif (! empty($badge)): ?>
        <?= component('badge', ['label' => $badge[0], 'variant' => $badge[1] ?? 'category', 'class' => 'lh-post-badge']) ?>
        <?php endif ?>
    </header>

    <?php if (! empty($link)): ?>
    <p class="lh-post-link">
        <?= component('badge', ['label' => $link['label'], 'variant' => 'sun']) ?>
        <span><?= esc($link['text']) ?></span>
    </p>
    <?php endif ?>

    <?php if (! empty($rating)): ?>
    <p class="lh-post-rating" aria-label="Note : <?= (int) $rating ?> sur 5">
        <?php for ($i = 0; $i < (int) $rating; $i++): ?>
        <img src="<?= esc(icon_url('interface/star'), 'attr') ?>" alt="" width="14" height="14">
        <?php endfor ?>
    </p>
    <?php endif ?>

    <?php if (! empty($subject)): ?><h2 class="lh-post-title"><?= esc($subject) ?></h2><?php endif ?>
    <?php if (! empty($text)): ?><p class="lh-post-text"><?= esc($text) ?></p><?php endif ?>

    <?php if (! empty($reply)): ?>
    <div class="lh-post-reply">
        <span class="lh-avatar lh-avatar-sun" aria-hidden="true"><?= esc(mb_substr($reply['author'], 0, 1)) ?></span>
        <div>
            <p class="mb-1">
                <strong><?= esc($reply['author']) ?></strong>
                <?php if (! empty($reply['label'])): ?><?= component('badge', ['label' => $reply['label'], 'variant' => 'free', 'class' => 'ms-1']) ?><?php endif ?>
            </p>
            <p class="mb-0"><?= esc($reply['text']) ?></p>
        </div>
    </div>
    <?php endif ?>

    <?php if (! empty($linked)): ?>
    <div class="lh-post-linked">
        <?php if (! empty($linked['image'])): ?>
        <img class="lh-post-linked-img" src="<?= esc($linked['image'], 'attr') ?>" alt="" width="96" height="72">
        <?php endif ?>
        <div class="lh-post-linked-body">
            <?php if (! empty($linked['tags'])): ?>
            <p class="d-flex flex-wrap gap-2 mb-2">
                <?php foreach ($linked['tags'] as $i => $tag): ?>
                <?= component('badge', ['label' => $tag, 'variant' => $i === 0 ? 'white' : 'category']) ?>
                <?php endforeach ?>
            </p>
            <?php endif ?>
            <h3 class="lh-post-linked-title"><?= esc($linked['title']) ?></h3>
            <?php if (! empty($linked['meta'])): ?><p class="lh-post-meta mb-0"><?= esc($linked['meta']) ?></p><?php endif ?>
            <?php if (! empty($linked['place']) || ! empty($linked['date'])): ?>
            <div class="lh-event-meta">
                <?php if (! empty($linked['place'])): ?>
                <span class="lh-card-meta"><img src="<?= esc(icon_url('interface/pin'), 'attr') ?>" alt="" width="14" height="14"><span><span class="visually-hidden">Lieu : </span><?= esc($linked['place']) ?></span></span>
                <?php endif ?>
                <?php if (! empty($linked['date'])): ?>
                <span class="lh-card-meta"><img src="<?= esc(icon_url('interface/clock'), 'attr') ?>" alt="" width="14" height="14"><span><span class="visually-hidden">Date : </span><?= esc($linked['date']) ?></span></span>
                <?php endif ?>
            </div>
            <?php endif ?>
        </div>
        <?php if (! empty($linked['href']) && empty($actions)): ?>
        <?= component('bouton', ['label' => 'Voir la fiche', 'variant' => 'secondary', 'size' => 'sm', 'icon' => 'interface/chev', 'href' => $linked['href'], 'class' => 'lh-post-linked-btn']) ?>
        <?php endif ?>
    </div>
    <?php endif ?>

    <?php if (! empty($stats) || ! empty($actions)): ?>
    <footer class="lh-post-footer<?= ! empty($stats) ? ' lh-post-footer-sep' : '' ?>">
        <?php if (! empty($stats)): ?>
        <p class="lh-post-meta mb-0">
            <i class="bi bi-heart" aria-hidden="true"></i> <?= $pluriel((int) ($stats['reactions'] ?? 0), 'réaction') ?>
            <span aria-hidden="true">·</span> <?= $pluriel((int) ($stats['replies'] ?? 0), 'réponse') ?>
        </p>
        <?php endif ?>
        <?php if (! empty($actions)): ?>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($actions as $bouton): ?>
            <?= component('bouton', $bouton + ['variant' => 'secondary', 'size' => 'sm']) ?>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </footer>
    <?php endif ?>
</article>
