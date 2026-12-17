<?php
/**
 * Communauté : fil d'actualité (publications validées, forum, avis), filtres, règles et encarts latéraux.
 *
 * Squelette front : contenus d'exemple tirés de la maquette. Le contrôleur pourra les remplacer
 * en passant $posts, $semaine ou $discussions à la vue (mêmes clés que ci-dessous).
 *
 * @var list<array> $posts       Paramètres du composant post_communaute
 * @var list<array> $semaine     Paramètres du composant ligne_evenement (« Cette semaine »)
 * @var list<array> $discussions ['title', 'replies', 'href'] (« Discussions actives »)
 */
$posts ??= [
    [
        'type'    => 'publication',
        'author'  => 'Sarah M.',
        'action'  => 'a proposé une activité',
        'meta'    => 'BUT GEA · validée par l’équipe il y a 20 min',
        'badge'   => ['Nouvelle publication', 'free'],
        'linked'  => [
            'image' => base_url('assets/img/photos/beach.svg'),
            'title' => 'Balade au coucher du soleil',
            'tags'  => ['Activité', 'Proposé par un étudiant'],
            'place' => 'Plage du Havre',
            'date'  => 'Samedi 14 novembre · 17h30',
        ],
        'actions' => [
            ['label' => 'Voir la fiche', 'icon' => 'interface/chev', 'href' => site_url('activites')],
            ['label' => 'Voir les posts (3)', 'href' => site_url('forum')],
        ],
    ],
    [
        'type'    => 'forum',
        'author'  => 'Karim B.',
        'action'  => 'a posté dans le forum',
        'meta'    => 'Erasmus · il y a 1 h',
        'avatar'  => 'sun',
        'badge'   => ['Forum', 'category'],
        'link'    => ['label' => 'Bon plan', 'text' => 'lié à « Tarif étudiant au Sirius »'],
        'subject' => 'Quel justificatif présenter au cinéma ?',
        'text'    => 'La carte étudiante numérique est-elle acceptée, ou faut-il la carte physique ?',
        'reply'   => ['author' => 'Camille M.', 'label' => 'Réponse utile', 'text' => 'Oui, je l’ai montrée sur mon téléphone au guichet hier, aucun souci.'],
        'stats'   => ['reactions' => 3, 'replies' => 1],
        'actions' => [['label' => 'Ouvrir la discussion', 'icon' => 'interface/chev', 'href' => site_url('forum')]],
    ],
    [
        'type'   => 'avis',
        'author' => 'Léa D.',
        'action' => 'a laissé un avis',
        'meta'   => 'BUT Informatique · hier',
        'badge'  => ['Avis', 'sun'],
        'rating' => 5,
        'text'   => 'Le MuMa est gratuit pour les moins de 26 ans et la vue sur la mer depuis les salles est incroyable. Idéal un dimanche pluvieux !',
        'linked' => [
            'image' => base_url('assets/img/photos/museum.svg'),
            'title' => 'MuMa – Musée d’art moderne',
            'meta'  => 'Culture · Gratuit -26 ans',
            'href'  => site_url('activites'),
        ],
    ],
    [
        'type'    => 'discussion',
        'author'  => 'Tom R.',
        'action'  => 'a lancé une discussion',
        'meta'    => 'BUT GEA · hier',
        'avatar'  => 'sun',
        'badge'   => ['Discussion générale', 'category'],
        'subject' => 'Des colocs pour faire les courses à plusieurs ?',
        'text'    => 'On pourrait se retrouver le samedi matin au marché de la place Thiers et partager un caddie au drive. Qui est partant ?',
        'stats'   => ['reactions' => 6, 'replies' => 4],
        'actions' => [['label' => 'Ouvrir la discussion', 'icon' => 'interface/chev', 'href' => site_url('forum')]],
    ],
];

$semaine ??= [
    ['title' => 'Balade au coucher du soleil', 'day' => '14', 'month' => 'Nov', 'place' => 'Plage du Havre', 'href' => site_url('activites')],
    ['title' => 'Soirée jeux de société', 'day' => '19', 'month' => 'Nov', 'place' => 'Café ludique', 'href' => site_url('evenements')],
];

$discussions ??= [
    ['title' => 'On part ensemble depuis le campus ?', 'replies' => 5, 'href' => site_url('forum')],
    ['title' => 'Des colocs pour faire les courses ?', 'replies' => 4, 'href' => site_url('forum')],
    ['title' => 'Où se retrouve-t-on pour la balade ?', 'replies' => 1, 'href' => site_url('forum')],
];

// Onglets de l'espace communautaire (le catalogue n'a pas encore de route)
$onglets = [
    ['Fil d’actualité', 'categories/people', site_url('communaute'), true],
    ['Catalogue communautaire', 'categories/grid', '#', false],
    ['Forum', 'categories/tag', site_url('forum'), false],
];

$filtres = [
    'tout'        => ['Tout', 'categories/grid'],
    'publication' => ['Nouvelles publications', 'categories/tag'],
    'forum'       => ['Discussions du forum', 'categories/people'],
    'avis'        => ['Avis des étudiants', 'interface/star'],
];

$regles = [
    'Bienveillance et respect avant tout',
    'Pas de publicité ni de revente',
    'Rendez-vous dans des lieux publics',
    'Signale tout contenu gênant',
];

$initiale = session('connecte') === true ? initiales((string) session('user_nom')) : '?';
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/communaute.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-communaute">
        <header class="lh-communaute-header">
            <h1 class="mb-1">Communauté</h1>
            <p class="lh-lead mb-0">Les nouveautés de la communauté : publications validées, discussions du forum et avis des étudiants.</p>
        </header>

        <div class="lh-communaute-toolbar">
            <nav class="d-flex flex-wrap gap-2" aria-label="Espace communautaire">
                <?php foreach ($onglets as [$label, $icon, $href, $actif]): ?>
                <a class="lh-chip<?= $actif ? ' active' : '' ?>" href="<?= esc($href, 'attr') ?>"<?= $actif ? ' aria-current="page"' : '' ?>>
                    <img class="lh-chip-icon lh-chip-icon-invert" src="<?= esc(icon_url($icon), 'attr') ?>" alt="" width="15" height="15">
                    <?= esc($label) ?>
                </a>
                <?php endforeach ?>
            </nav>
            <?= component('bouton', ['label' => '+ Proposer une publication', 'size' => 'sm', 'href' => '#']) ?>
        </div>

        <div class="lh-communaute-grille">
            <!-- Colonne gauche : filtres et règles -->
            <aside class="lh-communaute-gauche" aria-label="Filtres et règles">
                <section class="lh-panel lh-communaute-bloc" aria-labelledby="t-filtres">
                    <h2 id="t-filtres" class="lh-communaute-bloc-titre">Filtrer le fil</h2>
                    <div class="lh-communaute-filtres" role="radiogroup" aria-labelledby="t-filtres">
                        <?php foreach ($filtres as $valeur => [$label, $icon]): ?>
                        <?= component('pastille', [
                            'label'  => $label,
                            'icon'   => $icon,
                            'name'   => 'filtre-fil',
                            'value'  => $valeur,
                            'type'   => 'radio',
                            'active' => $valeur === 'tout',
                            'id'     => 'filtre-' . $valeur,
                        ]) ?>
                        <?php endforeach ?>
                    </div>
                </section>

                <section class="lh-panel lh-communaute-bloc" aria-labelledby="t-regles">
                    <h2 id="t-regles" class="lh-communaute-bloc-titre">Règles de la communauté</h2>
                    <ul class="lh-communaute-regles">
                        <?php foreach ($regles as $regle): ?>
                        <li><i class="bi bi-flag-fill" aria-hidden="true"></i><?= esc($regle) ?></li>
                        <?php endforeach ?>
                    </ul>
                </section>
            </aside>

            <!-- Fil d'actualité -->
            <section class="lh-communaute-fil" aria-label="Fil d’actualité">
                <form class="lh-panel lh-communaute-bloc lh-composer" action="<?= site_url('forum') ?>" method="get">
                    <div class="lh-composer-ligne">
                        <span class="lh-avatar lh-avatar-blue" aria-hidden="true"><?= esc($initiale) ?></span>
                        <label class="visually-hidden" for="nouveau-post">Sujet de la discussion</label>
                        <input class="form-control" id="nouveau-post" name="sujet" type="text" placeholder="Lance une discussion générale avec la communauté…">
                        <?= component('bouton', ['label' => '+ Créer un post', 'size' => 'sm', 'type' => 'submit']) ?>
                    </div>
                    <p class="lh-post-meta mb-0">Pour parler d’une activité, d’un bon plan ou d’un événement précis, crée ton post depuis sa fiche.</p>
                </form>

                <?php foreach ($posts as $post): ?>
                    <?= component('post_communaute', $post) ?>
                <?php endforeach ?>
                <p class="lh-panel lh-communaute-bloc text-center text-muted-lh mb-0" id="fil-vide" hidden>Aucun élément pour ce filtre.</p>
            </section>

            <!-- Colonne droite : agenda, discussions, appel à publier -->
            <aside class="lh-communaute-droite" aria-label="En ce moment">
                <section class="lh-panel lh-communaute-bloc" aria-labelledby="t-semaine">
                    <h2 id="t-semaine" class="lh-communaute-bloc-titre">Cette semaine</h2>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($semaine as $evenement): ?>
                            <?= component('ligne_evenement', $evenement) ?>
                        <?php endforeach ?>
                    </div>
                </section>

                <section class="lh-panel lh-communaute-bloc" aria-labelledby="t-discussions">
                    <h2 id="t-discussions" class="lh-communaute-bloc-titre">Discussions actives</h2>
                    <ul class="lh-communaute-discussions">
                        <?php foreach ($discussions as $discussion): ?>
                        <li>
                            <i class="bi bi-chat-square" aria-hidden="true"></i>
                            <div>
                                <a href="<?= esc($discussion['href'], 'attr') ?>"><?= esc($discussion['title']) ?></a>
                                <p class="lh-post-meta mb-0"><?= (int) $discussion['replies'] ?> réponse<?= $discussion['replies'] > 1 ? 's' : '' ?></p>
                            </div>
                        </li>
                        <?php endforeach ?>
                    </ul>
                </section>

                <?= component('encart_bon_plan', [
                    'badge'     => 'Communauté',
                    'title'     => 'Tu connais un bon plan ?',
                    'text'      => 'Propose une activité, un bon plan ou un événement. L’équipe le vérifie avant de le publier.',
                    'linkLabel' => '+ Proposer une publication',
                    'linkHref'  => '#',
                    'class'     => 'lh-communaute-promo',
                ]) ?>
            </aside>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/communaute.js') ?>"></script>
<?= $this->endSection() ?>
