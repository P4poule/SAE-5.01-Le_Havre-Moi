<?php
$sections = [
    ['id' => 'conformite', 'title' => 'État de conformité', 'html' => '<p>Le Havre &amp; Moi vise la conformité au <abbr title="Référentiel général d’amélioration de l’accessibilité">RGAA</abbr> 4.1. Le site n’a pas encore fait l’objet d’un audit complet : il est donc <strong>non conforme</strong> à ce jour, au sens du référentiel.</p>'],
    ['id' => 'mesures', 'title' => 'Ce que nous avons mis en place', 'html' => '<ul>'
        . '<li>Navigation complète au clavier et lien « Aller au contenu » en haut de chaque page.</li>'
        . '<li>Contrastes de couleurs vérifiés sur la charte graphique.</li>'
        . '<li>Textes alternatifs sur les images porteuses d’information.</li>'
        . '<li>Formulaires avec libellés explicites et messages d’erreur lus par les lecteurs d’écran.</li>'
        . '<li>Mise en page adaptée aux mobiles et au zoom jusqu’à 200 %.</li></ul>'],
    ['id' => 'limites', 'title' => 'Limites connues', 'html' => '<p>La carte interactive reste difficile à utiliser sans la souris ou avec un lecteur d’écran. Les mêmes lieux sont disponibles sous forme de liste sur la page <a href="' . site_url('activites') . '">Activités</a>.</p>'],
    ['id' => 'signaler', 'title' => 'Signaler un problème', 'html' => '<p>Si tu n’arrives pas à accéder à un contenu ou à un service, écris-nous via la page <a' . lh_lien(site_url('contact'), true) . '>Contact</a> : nous te répondrons et te proposerons une alternative.</p>'],
    ['id' => 'recours', 'title' => 'Voies de recours', 'html' => '<p>Si tu n’obtiens pas de réponse satisfaisante, tu peux saisir le <a href="https://www.defenseurdesdroits.fr" rel="noopener" target="_blank">Défenseur des droits</a>.</p>'],
];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/infos.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-infos">
        <header class="lh-infos-header">
            <h1 class="mb-0">Accessibilité</h1>
        </header>
        <?= view('partials/texte_legal', ['sections' => $sections], ['saveData' => false]) ?>
    </div>
</div>
<?= $this->endSection() ?>
