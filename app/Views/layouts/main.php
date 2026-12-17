<?php
/**
 * Layout principal du site.
 *
 * Dans une page :
 *   <?= $this->extend('layouts/main') ?>
 *   <?= $this->section('content') ?> … <?= $this->endSection() ?>
 *
 * Variables disponibles : $title (titre de l'onglet), $activeNav (clé du lien actif de la navigation).
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf" data-nom="<?= csrf_token() ?>" content="<?= csrf_hash() ?>">
    <title><?= esc(isset($title) ? $title . ' - LeHavre & Moi' : 'LeHavre & Moi') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/logo/phare-fonce.svg?v=2') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;1,600&display=swap">

    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body class="d-flex flex-column min-vh-100" data-favoris="<?= site_url('compte/favoris') ?>" data-connexion="<?= site_url('connexion') ?>"<?= session('connecte') === true ? ' data-connecte' : '' ?>>
    <a class="visually-hidden-focusable position-absolute top-0 start-0 m-2 btn btn-primary btn-sm" href="#contenu">Aller au contenu</a>

    <?= $this->include('partials/navbar') ?>

    <main id="contenu" class="flex-grow-1 d-flex flex-column">
        <?= $this->include('partials/message_flash') ?>
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include(isset($adminTab) ? 'partials/footer_admin' : 'partials/footer') ?>

    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
