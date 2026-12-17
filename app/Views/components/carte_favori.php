<?php
/**
 * Carte d'un favori (page Mes favoris) : image avec le cœur (retirer des favoris), catégorie, infos et lien vers la fiche.
 *
 * @var string      $type     'activite' | 'evenement' | 'bon_plan' (filtre et requête de retrait)
 * @var int         $id       Identifiant de l'élément dans sa table
 * @var string      $name     Nom affiché (pas « title » : la page partage déjà $title avec les composants)
 * @var string      $image
 * @var string|null $category
 * @var list<array> $infos    Lignes [icône du dossier interface/ ou categories/, texte] (ex. ['interface/pin', 'Rue du Fort'])
 * @var string      $href     Fiche de l'élément
 */
?>
<article class="lh-panel lh-favori" data-type="<?= esc($type, 'attr') ?>" data-id="<?= (int) $id ?>">
    <div class="lh-favori-visuel">
        <img class="lh-favori-img" src="<?= esc($image, 'attr') ?>" alt="" loading="lazy">
        <?= component('bouton_icone', [
            'icon'       => 'interface/heart-small',
            'iconActive' => 'interface/heart-small-active',
            'iconSize'   => 16,
            'label'      => 'Retirer ' . $name . ' des favoris',
            'variant'    => 'small',
            'class'      => 'lh-favori-coeur',
            'href'       => null, // sinon le $href de la carte est hérité et le cœur devient un lien
            'attrs'      => ['aria-pressed' => 'true', 'data-favori-retirer' => true],
        ]) ?>
    </div>
    <div class="lh-favori-body">
        <?php if (! empty($category)): ?><?= component('badge', ['label' => $category]) ?><?php endif ?>
        <h3 class="lh-favori-titre"><?= esc($name) ?></h3>
        <?php foreach ($infos ?? [] as [$icone, $texte]): ?>
        <p class="lh-card-meta mb-1"><img src="<?= esc(icon_url($icone), 'attr') ?>" alt="" width="14" height="14"><?= esc($texte) ?></p>
        <?php endforeach ?>
        <?= component('bouton', ['label' => 'Voir la fiche', 'variant' => 'secondary', 'size' => 'sm', 'block' => true, 'href' => $href, 'class' => 'lh-favori-lien']) ?>
    </div>
</article>
