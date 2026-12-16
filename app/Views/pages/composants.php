<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
// Exemple d'appel affiché sous chaque composant
$code = static fn (string $snippet): string => '<code class="lh-demo-code">' . esc($snippet) . '</code>';
?>
<div class="lh-container py-5">

    <!-- En-tête -->
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div class="d-flex flex-column gap-3">
            <?= component('logo', ['size' => 'lg', 'href' => false]) ?>
            <p class="lh-lead mb-0">Page de test des composants - Plateforme web &amp; mobile pour les étudiants du Havre</p>
        </div>
        <p class="lh-script mb-0">Le Havre à portée de main !</p>
    </div>

    <!-- Couleurs -->
    <section class="mb-5" aria-labelledby="t-couleurs">
        <h2 id="t-couleurs" class="lh-overline mb-3">Couleurs</h2>
        <div class="row g-3">
            <?php foreach ([
                ['Bleu Havre', '#0B4F6C', 'Titres, boutons', '--lh-blue'],
                ['Bleu clair', '#5FB3CB', 'Icônes, liens', '--lh-sky'],
                ['Turquoise', '#A7E3D2', 'Fonds, tags gratuits', '--lh-turquoise'],
                ['Jaune soleil', '#FFD54F', 'Bons plans, accents', '--lh-sun'],
                ['Encre', '#14313F', 'Texte principal', '--lh-ink'],
                ['Fond', '#F3F8FA', 'Arrière-plan', '--lh-bg'],
            ] as [$name, $hex, $usage, $var]): ?>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="lh-swatch" style="background: var(<?= $var ?>)"></div>
                <div class="lh-swatch-name"><?= esc($name) ?></div>
                <div class="lh-swatch-meta"><?= $hex ?><br><?= esc($usage) ?><br><code><?= $var ?></code></div>
            </div>
            <?php endforeach ?>
        </div>
    </section>

    <div class="row g-5 mb-5">
        <!-- Typographie -->
        <section class="col-lg-6" aria-labelledby="t-typo">
            <h2 id="t-typo" class="lh-overline mb-3">Typographie – Inter</h2>
            <div class="d-flex flex-column gap-3">
                <p class="h1">Titre H1 - 44</p>
                <p class="h2">Titre H2 - 28</p>
                <p class="h3">Titre de carte - 18</p>
                <p class="lh-lead mb-0">Texte courant - 15 – lisible, contrasté, phrases courtes.</p>
                <p class="lh-script mb-0">Accroche manuscrite - Caveat</p>
            </div>
        </section>

        <!-- Boutons, chips, badges, recherche -->
        <section class="col-lg-6" aria-labelledby="t-composants">
            <h2 id="t-composants" class="lh-overline mb-3">Composants</h2>

            <div class="d-flex flex-wrap gap-2 mb-1">
                <?= component('bouton', ['label' => 'Bouton principal']) ?>
                <?= component('bouton', ['label' => 'Secondaire', 'variant' => 'secondary']) ?>
                <?= component('bouton', ['label' => 'Bon plan', 'variant' => 'sun']) ?>
            </div>
            <?= $code("component('bouton', ['label' => 'Bouton principal', 'variant' => 'primary|secondary|sun', 'href' => …])") ?>

            <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mb-1">
                <?= component('bouton', ['label' => 'Se connecter', 'icon' => 'interface/user', 'size' => 'sm']) ?>
                <?= component('bouton_icone', ['icon' => 'interface/heart-nav', 'label' => 'Mes favoris']) ?>
            </div>
            <?= $code("component('bouton', ['label' => 'Se connecter', 'icon' => 'interface/user', 'size' => 'sm'])  -  component('bouton_icone', ['icon' => 'interface/heart-nav', 'label' => 'Mes favoris'])") ?>

            <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mb-1">
                <?= component('pastille', ['label' => 'Culture', 'icon' => 'categories/culture', 'iconActive' => 'pastilles/culture-active', 'active' => true, 'id' => 'chip-culture']) ?>
                <?= component('pastille', ['label' => 'Nature', 'icon' => 'pastilles/leaf', 'id' => 'chip-nature']) ?>
                <?= component('badge', ['label' => 'Culture']) ?>
                <?= component('badge', ['label' => 'Gratuit', 'variant' => 'free']) ?>
                <?= component('badge', ['label' => '-50%', 'variant' => 'promo']) ?>
            </div>
            <?= $code("component('pastille', ['label' => 'Nature', 'icon' => 'pastilles/leaf', 'name' => 'categories[]'])  -  component('badge', ['label' => 'Gratuit', 'variant' => 'category|free|white|promo'])") ?>

            <div class="mt-3 mb-1" style="max-width: 320px">
                <?= component('barre_recherche') ?>
            </div>
            <?= $code("component('barre_recherche', ['action' => site_url('recherche'), 'placeholder' => 'Rechercher…'])") ?>
            <div class="mt-3 mb-1">
                <?= component('formulaire/fourchette_prix', ['prefixe' => 'budget', 'plafond' => 80]) ?>
            </div>
            <?= $code("component('formulaire/fourchette_prix', ['prefixe' => 'budget', 'plafond' => 80])") ?>
        </section>
    </div>

    <!-- Catégories -->
    <section class="mb-5" aria-labelledby="t-categories">
        <h2 id="t-categories" class="lh-overline mb-3">Icônes catégories</h2>
        <div class="d-flex flex-wrap gap-3 mb-1">
            <?php foreach ([
                ['Culture', 'categories/culture'], ['Nature', 'categories/leaf'], ['Sport', 'categories/sport'], ['Sorties', 'categories/music'],
                ['Restos', 'categories/food'], ['Étudiants', 'categories/people'], ['Découvrir', 'categories/compass'], ['Carte', 'categories/map'],
                ['Agenda', 'categories/cal'], ['Bons plans', 'categories/tag'], ['Transport', 'categories/bus'], ['Favori', 'categories/heart'],
            ] as [$label, $icon]): ?>
                <?= component('tuile_categorie', ['label' => $label, 'icon' => $icon, 'href' => '#']) ?>
            <?php endforeach ?>
        </div>
        <?= $code("component('tuile_categorie', ['label' => 'Culture', 'icon' => 'categories/culture', 'href' => site_url('activites?categorie=culture')])") ?>
    </section>

    <!-- En-tête de section -->
    <section class="mb-5" aria-labelledby="t-section">
        <h2 id="t-section" class="lh-overline mb-3">En-tête de section</h2>
        <div class="bg-lh rounded-4 p-4">
            <?= component('entete_section', [
                'title'     => 'À la une cette semaine',
                'subtitle'  => 'Les activités préférées des étudiants',
                'linkLabel' => 'Voir toutes les activités',
                'linkHref'  => '#',
            ]) ?>
        </div>
        <?= $code("component('entete_section', ['title' => …, 'subtitle' => …, 'linkLabel' => …, 'linkHref' => …])") ?>
    </section>

    <!-- Cartes activité -->
    <section class="mb-5" aria-labelledby="t-cartes">
        <h2 id="t-cartes" class="lh-overline mb-3">Carte activité</h2>
        <div class="row g-4">
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <?= component('carte_activite', [
                    'title'    => 'MuMa – Musée d’art moderne',
                    'image'    => base_url('assets/img/photos/museum.svg'),
                    'category' => 'Culture',
                    'address'  => '2 bd Clemenceau',
                    'hours'    => '11h – 18h',
                    'price'    => 'Gratuit -26 ans',
                    'free'     => true,
                    'rating'   => 4.7,
                    'href'     => '#',
                ]) ?>
            </div>
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <?= component('carte_activite', [
                    'title'    => 'Plage du Havre',
                    'image'    => base_url('assets/img/photos/beach.svg'),
                    'category' => 'Nature',
                    'address'  => 'Bd Albert 1er',
                    'hours'    => 'Accès libre',
                    'price'    => 'Gratuit',
                    'free'     => true,
                    'rating'   => 4.6,
                    'href'     => '#',
                ]) ?>
            </div>
            <div class="col-lg-4 col-xl-6">
                <div class="lh-note h-100">
                    <p class="lh-note-title">Notes pour l’équipe</p>
                    <ul>
                        <li>Les visuels sont des illustrations temporaires : à remplacer par de vraies photos.</li>
                        <li>Chaque activité affiche : nom, description, adresse, horaires, catégorie, tarif, lien officiel, photo, transports.</li>
                        <li>Le gratuit et les tarifs réduits sont toujours mis en avant (turquoise / jaune).</li>
                        <li>Pas de traduction intégrée : la traduction du navigateur suffit (retour client).</li>
                        <li>Données (prix, horaires) indicatives, à vérifier avant mise en ligne.</li>
                    </ul>
                </div>
            </div>
        </div>
        <?= $code("component('carte_activite', ['title', 'image', 'category', 'address', 'hours', 'price', 'free' => true, 'promo' => '-50%', 'rating' => 4.7, 'href'])") ?>
    </section>

    <!-- Logos -->
    <section aria-labelledby="t-logos">
        <h2 id="t-logos" class="lh-overline mb-3">Logo</h2>
        <div class="d-flex flex-wrap gap-4 align-items-center">
            <div class="p-4 border rounded-4"><?= component('logo') ?></div>
            <div class="p-4 rounded-4" style="background: var(--lh-blue)"><?= component('logo', ['variant' => 'light']) ?></div>
        </div>
        <?= $code("component('logo', ['variant' => 'dark|light', 'size' => 'md|lg'])") ?>
    </section>
</div>
<?= $this->endSection() ?>
