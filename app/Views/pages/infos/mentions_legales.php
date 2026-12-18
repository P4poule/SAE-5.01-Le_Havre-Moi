<?php
$sections = [
    ['id' => 'editeur', 'title' => 'Éditeur du site', 'html' => '<p>Le Havre &amp; Moi est un projet étudiant réalisé dans le cadre de la SAE 5.01 par des étudiants du BUT GEA et du BUT Informatique de l’IUT du Havre, rue Boris Vian, 76600 Le Havre.</p>'],
    ['id' => 'hebergement', 'title' => 'Hébergement', 'html' => '<p>Le site est hébergé sur les serveurs du département Informatique de l’IUT du Havre.</p>'],
    ['id' => 'rgpd', 'title' => 'Données personnelles (RGPD)', 'html' => '<p>Les données collectées (nom d’utilisateur, adresse e-mail, favoris, publications) servent uniquement au fonctionnement du site. Les mots de passe sont chiffrés. Tu peux consulter, modifier ou supprimer tes données à tout moment depuis ton espace, ou en nous écrivant via la page Contact.</p>'
        . '<p>Le détail figure dans la <a href="' . site_url('confidentialite') . '">politique de confidentialité</a>.</p>'],
    ['id' => 'cookies', 'title' => 'Cookies', 'html' => '<p>Le site utilise uniquement des cookies techniques nécessaires à la connexion (session). Aucun cookie publicitaire n’est déposé.</p>'],
    ['id' => 'propriete', 'title' => 'Propriété intellectuelle', 'html' => '<p>Les textes, logos et visuels du site sont la propriété de leurs auteurs. Les informations sur les lieux et les offres sont fournies à titre indicatif.</p>'],
    ['id' => 'contact', 'title' => 'Contact', 'html' => '<p>Pour toute question : <a href="mailto:contact@lehavre-et-moi.fr">contact@lehavre-et-moi.fr</a> ou via le <a' . lh_lien(site_url('contact'), true) . '>formulaire de contact</a>.</p>'],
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
            <h1 class="mb-0">Mentions légales</h1>
        </header>
        <?= view('partials/texte_legal', ['sections' => $sections], ['saveData' => false]) ?>
    </div>
</div>
<?= $this->endSection() ?>
