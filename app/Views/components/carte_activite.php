<?php
/**
 * Carte activité
 *
 * @var string      $title
 * @var string      $image      URL de l'image (photo de l'activité)
 * @var string|null $category   Badge en haut à gauche (ex. 'Culture')
 * @var string|null $address
 * @var string|null $hours
 * @var string|null $price      Libellé du tarif (ex. 'Gratuit -26 ans')
 * @var bool        $free       Affiche le badge « Gratuit »
 * @var string|null $promo      Badge promo (ex. '-50%')
 * @var float|null  $rating     Note sur 5
 * @var string|null $resume     Texte court sous le titre (ex. bons plans)
 * @var string      $href       Lien « Voir plus »
 * @var string      $cta        Libellé du lien (défaut 'Voir plus')
 * @var bool        $favorite   Déjà en favori
 * @var string|null $favoriType Type pour les routes favoris ('Activite', 'Evenement', 'BonPlan') ;
 * @var int|null    $favoriId   avec $favoriId, le cœur enregistre le favori (sinon, simple bascule visuelle)
 */
$attrsCoeur = ['aria-pressed' => ! empty($favorite) ? 'true' : 'false', 'data-lh-favorite' => true];
if (! empty($favoriType) && ! empty($favoriId)) {
    $attrsCoeur['data-favori'] = $favoriType . '/' . (int) $favoriId;
}
?>
<article class="lh-card">
    <div class="lh-card-visual">
        <img class="lh-card-img" src="<?= esc($image, 'attr') ?>" alt="" loading="lazy">
        <?php if (! empty($category)): ?><?= component('badge', ['label' => $category, 'variant' => 'white']) ?><?php endif ?>
        <?= component('bouton_icone', [
            'icon'       => 'interface/heart-small',
            'reserve'    => true,
            'iconActive' => 'interface/heart-small-active',
            'iconSize' => 16,
            'label'    => ! empty($favorite) ? 'Retirer des favoris' : 'Ajouter aux favoris',
            'variant'  => 'small',
            'class'    => 'lh-card-fav',
            'href'     => null, // sinon le $href de la carte est hérité et le cœur devient un lien
            'attrs'    => $attrsCoeur,
        ]) ?>
    </div>
    <div class="lh-card-body">
        <h3 class="lh-card-title"><?= esc($title) ?></h3>
        <?php if (! empty($resume)): ?><p class="lh-card-resume"><?= esc($resume) ?></p><?php endif ?>
        <?php if (! empty($address)): ?>
        <div class="lh-card-meta"><img src="<?= esc(icon_url('interface/pin'), 'attr') ?>" alt="" width="14" height="14"><span><span class="visually-hidden">Adresse : </span><?= esc($address) ?></span></div>
        <?php endif ?>
        <?php if (! empty($hours)): ?>
        <div class="lh-card-meta"><img src="<?= esc(icon_url('interface/clock'), 'attr') ?>" alt="" width="14" height="14"><span><span class="visually-hidden">Horaires : </span><?= esc($hours) ?></span></div>
        <?php endif ?>
        <div class="lh-card-price">
            <?php if (! empty($price)): ?><span class="lh-card-price-label"><?= esc($price) ?></span><?php endif ?>
            <?php if (! empty($free)): ?><?= component('badge', ['label' => 'Gratuit', 'variant' => 'free']) ?><?php endif ?>
            <?php if (! empty($promo)): ?><?= component('badge', ['label' => $promo, 'variant' => 'promo']) ?><?php endif ?>
            <?php if (isset($rating)): ?>
            <span class="lh-card-rating">
                <img src="<?= esc(icon_url('interface/star'), 'attr') ?>" alt="" width="13" height="13">
                <span><span class="visually-hidden">Note : </span><?= esc(number_format((float) $rating, 1, ',', '')) ?></span>
            </span>
            <?php endif ?>
        </div>
        <?= component('bouton', ['label' => $cta ?? 'Voir plus', 'href' => $href ?? '#', 'block' => true]) ?>
    </div>
</article>
