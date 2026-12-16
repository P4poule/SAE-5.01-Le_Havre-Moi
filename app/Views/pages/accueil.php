<?php
/**
 * Page d'accueil : bandeau de recherche, activités à la une, événements à venir, bon plan et atouts du site.
 *
 * Contenus d'exemple tirés de la maquette : le contrôleur peut les remplacer en passant
 * $activites, $evenements ou $bonPlan à la vue (mêmes clés que ci-dessous).
 *
 * @var list<array> $activites  Paramètres du composant carte_activite (4 activités à la une)
 * @var list<array> $evenements Paramètres du composant ligne_evenement (3 prochains événements)
 * @var array       $bonPlan    Paramètres du composant encart_bon_plan
 */
$activites ??= [
    [
        'title'    => 'MuMa – Musée d’art moderne',
        'image'    => base_url('assets/img/photos/museum.svg'),
        'category' => 'Culture',
        'address'  => '2 bd Clemenceau',
        'hours'    => '11h – 18h',
        'price'    => 'Gratuit -26 ans',
        'free'     => true,
        'rating'   => 4.7,
        'href'     => site_url('activites'),
    ],
    [
        'title'    => 'Plage du Havre',
        'image'    => base_url('assets/img/photos/beach.svg'),
        'category' => 'Nature',
        'address'  => 'Bd Albert 1er',
        'hours'    => 'Accès libre',
        'price'    => 'Gratuit',
        'free'     => true,
        'rating'   => 4.6,
        'href'     => site_url('activites'),
    ],
    [
        'title'    => 'Le Volcan – Scène nationale',
        'image'    => base_url('assets/img/photos/volcan.svg'),
        'category' => 'Sorties',
        'address'  => '8 pl. Oscar Niemeyer',
        'hours'    => 'Selon spectacle',
        'price'    => 'Dès 8 €',
        'rating'   => 4.8,
        'href'     => site_url('activites'),
    ],
    [
        'title'    => 'Jardins suspendus',
        'image'    => base_url('assets/img/photos/jardins.svg'),
        'category' => 'Nature',
        'address'  => 'Rue du Fort',
        'hours'    => '10h30 – 18h',
        'price'    => 'Gratuit',
        'free'     => true,
        'rating'   => 4.7,
        'href'     => site_url('activites'),
    ],
];

$evenements ??= [
    ['title' => 'Soirée d’intégration étudiante', 'day' => '14', 'month' => 'Nov', 'place' => 'Docks Vauban', 'hours' => '19h – 23h', 'price' => 'Gratuit', 'free' => true, 'href' => site_url('evenements')],
    ['title' => 'Concert électro – Le Tetris', 'day' => '21', 'month' => 'Nov', 'place' => 'Fort de Tourneville', 'hours' => '20h30', 'price' => '12 € étudiant', 'href' => site_url('evenements')],
    ['title' => 'Nocturne gratuite au MuMa', 'day' => '28', 'month' => 'Nov', 'place' => 'MuMa', 'hours' => '18h – 22h', 'price' => 'Gratuit', 'free' => true, 'href' => site_url('evenements')],
];

$bonPlan ??= [
    'title'     => 'Le MuMa est gratuit pour les moins de 26 ans',
    'text'      => 'Présente ta carte étudiante à l’accueil.',
    'linkLabel' => 'Voir tous les bons plans',
    'linkHref'  => site_url('bons-plans'),
];

$raccourcis = [
    ['Activités', 'categories/grid', site_url('activites')],
    ['Carte', 'categories/map', site_url('carte')],
    ['Événements', 'categories/cal', site_url('evenements')],
    ['Bons plans', 'categories/tag', site_url('bons-plans')],
];

$atouts = [
    ['categories/compass', 'Découvre Le Havre', 'Lieux, culture, nature : tous les repères pour bien démarrer.'],
    ['categories/search', 'Un accès facile', 'Recherche, filtres et carte pour trouver en quelques secondes.'],
    ['categories/euro', 'Des prix étudiants', 'Le gratuit et les tarifs réduits toujours mis en avant.'],
    ['categories/people', 'Intégration', 'Soirées, événements et rencontres avec d’autres étudiants.'],
];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Bandeau d'accueil -->
<section class="lh-hero" aria-labelledby="hero-titre">
    <div class="lh-container lh-hero-content">
        <h1 id="hero-titre" class="lh-hero-title">Le Havre<br>a tant à <span>t’offrir</span>&nbsp;!</h1>
        <p class="lh-hero-lead">Découvre la ville, trouve tes activités, tes événements et tes bons plans étudiants, au même endroit.</p>

        <?= component('barre_recherche', [
            'action'      => site_url('recherche'),
            'placeholder' => 'Rechercher une activité, un lieu, un événement…',
            'button'      => 'Rechercher',
            'size'        => 'lg',
        ]) ?>

        <nav class="lh-hero-shortcuts" aria-label="Accès rapides">
            <?php foreach ($raccourcis as [$label, $icon, $href]): ?>
                <?= component('tuile_categorie', ['label' => $label, 'icon' => $icon, 'href' => $href, 'variant' => 'hero']) ?>
            <?php endforeach ?>
        </nav>
    </div>
    <img class="lh-hero-city" src="<?= base_url('assets/img/illustrations/ville.svg') ?>" alt="" width="740" height="330">
    <img class="lh-hero-wave" src="<?= base_url('assets/img/illustrations/vague.svg') ?>" alt="" width="1440" height="40">
</section>

<div class="bg-lh">
    <div class="lh-container lh-home">
        <!-- À la une -->
        <section aria-label="À la une cette semaine">
            <?= component('entete_section', [
                'title'     => 'À la une cette semaine',
                'subtitle'  => 'Les activités préférées des étudiants',
                'linkLabel' => 'Voir toutes les activités',
                'linkHref'  => site_url('activites'),
                'class'     => 'mb-4',
            ]) ?>
            <div class="row g-4">
                <?php foreach ($activites as $activite): ?>
                <div class="col-sm-6 col-xl-3">
                    <?= component('carte_activite', $activite) ?>
                </div>
                <?php endforeach ?>
            </div>
        </section>

        <div class="lh-home-split">
            <!-- Événements à venir -->
            <section class="lh-panel lh-home-events" aria-labelledby="evenements-titre">
                <div class="lh-section-header mb-3">
                    <h2 id="evenements-titre" class="lh-home-events-title">Événements à venir</h2>
                    <a href="<?= site_url('evenements') ?>" class="lh-link-arrow">
                        Voir le calendrier
                        <img src="<?= esc(icon_url('interface/chev'), 'attr') ?>" alt="" width="15" height="15">
                    </a>
                </div>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($evenements as $evenement): ?>
                        <?= component('ligne_evenement', $evenement) ?>
                    <?php endforeach ?>
                </div>
            </section>

            <!-- Bon plan mis en avant -->
            <?= component('encart_bon_plan', $bonPlan) ?>
        </div>
    </div>
</div>

<!-- Pourquoi LeHavre & Moi -->
<section class="lh-container lh-why" aria-labelledby="pourquoi-titre">
    <h2 id="pourquoi-titre" class="text-center">Pourquoi Le Havre &amp; Moi&nbsp;?</h2>
    <div class="row g-4 lh-why-list">
        <?php foreach ($atouts as [$icon, $titre, $texte]): ?>
        <div class="col-sm-6 col-lg-3 lh-why-item">
            <span class="lh-why-icon"><img src="<?= esc(icon_url($icon), 'attr') ?>" alt="" width="22" height="22"></span>
            <h3 class="lh-why-title"><?= esc($titre) ?></h3>
            <p class="lh-why-text"><?= esc($texte) ?></p>
        </div>
        <?php endforeach ?>
    </div>
</section>
<?= $this->endSection() ?>
