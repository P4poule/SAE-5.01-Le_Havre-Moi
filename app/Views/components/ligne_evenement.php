<?php
/**
 * Ligne d'événement (liste « Événements à venir ») : pastille de date, titre, lieu, horaire et tarif.
 * Toute la ligne est cliquable.
 *
 * @var string      $title
 * @var string      $day        Jour (ex. '14')
 * @var string      $month      Mois abrégé (ex. 'Nov')
 * @var string|null $datetime   Date ISO pour <time> (ex. '2026-11-14')
 * @var string|null $place
 * @var string|null $hours
 * @var string|null $price      Libellé du badge de tarif (ex. 'Gratuit', '12 € étudiant')
 * @var bool        $free       Badge turquoise « gratuit » au lieu du badge bleu pâle
 * @var string      $href
 * @var string|null $visuel     Version détaillée (page Événements) : URL de l'image
 * @var list<array> $etiquettes [libellé, variante du composant badge], au-dessus du titre
 * @var int|null    $favoriId   Identifiant de l'événement : ajoute le cœur et le bouton « Détails »
 * @var bool        $favorite   Déjà en favori
 */
?>
<article class="lh-event<?= ! empty($visuel) ? ' lh-event-detail' : '' ?>">
    <?php if (! empty($visuel)): ?><img class="lh-event-img" src="<?= esc($visuel, 'attr') ?>" alt="" loading="lazy"><?php endif ?>
    <?php if (! empty($day)): ?>
    <time class="lh-event-date"<?= ! empty($datetime) ? ' datetime="' . esc($datetime, 'attr') . '"' : '' ?>>
        <span class="lh-event-day"><?= esc($day) ?></span>
        <span class="lh-event-month"><?= esc($month) ?></span>
    </time>
    <?php endif ?>
    <div class="lh-event-body">
        <?php if (! empty($etiquettes)): ?>
        <div class="d-flex flex-wrap gap-2 mb-2">
            <?php foreach ($etiquettes as [$texteBadge, $varianteBadge]): ?><?= component('badge', ['label' => $texteBadge, 'variant' => $varianteBadge]) ?><?php endforeach ?>
        </div>
        <?php endif ?>
        <h3 class="lh-event-title"><a class="stretched-link" href="<?= esc($href ?? '#', 'attr') ?>"><?= esc($title) ?></a></h3>
        <div class="lh-event-meta">
            <?php if (! empty($place)): ?>
            <span class="lh-card-meta"><img src="<?= esc(icon_url('interface/pin'), 'attr') ?>" alt="" width="14" height="14"><span><span class="visually-hidden">Lieu : </span><?= esc($place) ?></span></span>
            <?php endif ?>
            <?php if (! empty($hours)): ?>
            <span class="lh-card-meta"><img src="<?= esc(icon_url('interface/clock'), 'attr') ?>" alt="" width="14" height="14"><span><span class="visually-hidden">Horaires : </span><?= esc($hours) ?></span></span>
            <?php endif ?>
        </div>
    </div>
    <?php if (! empty($price)): ?>
    <?= component('badge', ['label' => $price, 'variant' => ! empty($free) ? 'free' : 'category', 'class' => 'lh-event-price']) ?>
    <?php endif ?>
    <?php if (! empty($favoriId)): ?>
    <div class="lh-event-actions">
        <?= component('bouton_icone', [
            'icon'       => 'interface/heart-nav',
            'reserve'    => true,
            'iconActive' => 'interface/heart-small-active',
            'label'      => ! empty($favorite) ? 'Retirer des favoris' : 'Ajouter aux favoris',
            'href'       => null, // sinon le $href de la ligne est hérité et le cœur devient un lien
            'attrs'      => ['aria-pressed' => ! empty($favorite) ? 'true' : 'false', 'data-lh-favorite' => true, 'data-favori' => 'Evenement/' . (int) $favoriId],
        ]) ?>
        <?= component('bouton', ['label' => 'Détails', 'variant' => 'secondary', 'href' => $href, 'attrs' => ['aria-label' => 'Détails : ' . $title]]) ?>
    </div>
    <?php endif ?>
</article>
