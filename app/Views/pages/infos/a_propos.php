<?php
/**
 * À propos : bandeau, mission, rubriques du site et appel au contact.
 */
$piliers = [
    ['categories/map', 'Découvrir', 'Une carte et un catalogue pour trouver les lieux incontournables de la ville.'],
    ['categories/euro', 'Économiser', 'Des activités gratuites et des réductions réservées aux étudiants.'],
    ['categories/people', 'Se rencontrer', 'Un espace communautaire pour échanger et organiser des sorties ensemble.'],
];

$rubriques = [
    ['Activités', 'categories/grid', site_url('activites')],
    ['Carte', 'categories/map', site_url('carte')],
    ['Événements', 'categories/cal', site_url('evenements')],
    ['Bons plans', 'categories/tag', site_url('bons-plans')],
    ['Communauté', 'categories/people', site_url('communaute'), true],
];

?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/infos.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Bandeau -->
<section class="lh-hero lh-apropos-hero" aria-labelledby="t-apropos">
    <div class="lh-container lh-hero-content">
        <h1 id="t-apropos" class="lh-hero-title">Le guide des <span>étudiants</span><br>du Havre</h1>
        <p class="lh-hero-lead">Sorties, activités et bons plans, rassemblés au même endroit pour découvrir la ville selon tes envies et ton budget.</p>
    </div>
    <img class="lh-hero-city" src="<?= base_url('assets/img/illustrations/ville.svg') ?>" alt="" width="740" height="330">
    <img class="lh-hero-wave" src="<?= base_url('assets/img/illustrations/vague.svg') ?>" alt="" width="1440" height="40">
</section>

<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-apropos">
        <!-- Mission -->
        <section class="lh-apropos-mission" aria-labelledby="t-mission">
            <div>
                <h2 id="t-mission">Notre mission</h2>
                <p>Les sorties, activités et bons plans du Havre sont dispersés sur de nombreux sites et réseaux sociaux. Le Havre &amp; Moi les rassemble en un seul endroit pour aider les étudiants, et surtout les nouveaux arrivants, à trouver leurs repères dans la ville.</p>
                <p class="lh-script lh-apropos-slogan mb-0">Le Havre à portée de main&nbsp;!</p>
            </div>
            <ul class="lh-panel lh-apropos-piliers">
                <?php foreach ($piliers as [$icon, $titre, $texte]): ?>
                <li>
                    <span class="lh-why-icon" aria-hidden="true"><img src="<?= esc(icon_url($icon), 'attr') ?>" alt="" width="22" height="22"></span>
                    <div>
                        <h3 class="lh-why-title"><?= esc($titre) ?></h3>
                        <p class="lh-why-text"><?= esc($texte) ?></p>
                    </div>
                </li>
                <?php endforeach ?>
            </ul>
        </section>

        <!-- Rubriques du site -->
        <section class="text-center" aria-labelledby="t-rubriques">
            <h2 id="t-rubriques">Ce que tu trouveras ici</h2>
            <p class="lh-lead">Tout le site en un coup d’œil.</p>
            <nav class="lh-apropos-rubriques" aria-labelledby="t-rubriques">
                <?php foreach ($rubriques as $rubrique):
                    [$label, $icon, $href, $reserve] = $rubrique + [3 => false]; ?>
                    <?= component('tuile_categorie', ['label' => $label, 'icon' => $icon, 'href' => $href, 'reserve' => $reserve]) ?>
                <?php endforeach ?>
            </nav>
        </section>


        <!-- Appel au contact -->
        <section class="lh-apropos-cta" aria-labelledby="t-cta">
            <div>
                <h2 id="t-cta">Une idée, un bon plan, une remarque&nbsp;?</h2>
                <p class="mb-0">L’équipe lit tous les messages et vérifie chaque proposition avant de la publier.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?= component('bouton', ['label' => 'Nous contacter', 'reserve' => true, 'size' => 'sm', 'href' => site_url('contact')]) ?>
                <?= component('bouton', ['label' => 'Proposer un bon plan', 'reserve' => true, 'size' => 'sm', 'variant' => 'secondary', 'href' => '#']) ?>
            </div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
