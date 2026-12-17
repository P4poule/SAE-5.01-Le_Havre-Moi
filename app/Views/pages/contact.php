<?php
/**
 * Contact : formulaire (table contact : nom, message) et coordonnées.
 * Un visiteur non connecté indique son nom ; un étudiant connecté n'écrit que son message.
 */
$connecte = session('connecte') === true;
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/infos.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="lh-hero lh-contact-hero" aria-labelledby="t-contact">
    <div class="lh-container lh-hero-content">
        <h1 id="t-contact" class="lh-hero-title">Une question&nbsp;?<br>Une suggestion&nbsp;?</h1>
        <p class="lh-hero-lead">L’équipe LeHavre &amp; Moi est là pour toi&nbsp;!</p>
    </div>
    <img class="lh-hero-city" src="<?= base_url('assets/img/illustrations/ville.svg') ?>" alt="" width="740" height="330">
    <img class="lh-hero-wave" src="<?= base_url('assets/img/illustrations/vague.svg') ?>" alt="" width="1440" height="40">
</section>

<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-infos lh-contact">
        <form class="lh-panel lh-infos-panel" method="post" action="<?= site_url('contact') ?>" aria-labelledby="t-formulaire">
            <?= csrf_field() ?>
            <h2 id="t-formulaire" class="h3 fw-bold mb-3">Nous contacter</h2>
            <?php if (! $connecte): ?>
            <?= component('formulaire/champ', ['name' => 'nom', 'label' => 'Nom *', 'placeholder' => 'Ton nom', 'required' => true, 'attrs' => ['autocomplete' => 'name', 'maxlength' => 100]]) ?>
            <?php endif ?>
            <?= component('formulaire/champ', ['name' => 'message', 'label' => 'Message *', 'type' => 'textarea', 'placeholder' => 'Ton message…', 'required' => true, 'attrs' => ['rows' => 5]]) ?>
            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-send" aria-hidden="true"></i>Envoyer</button>
        </form>

        <aside class="d-flex flex-column gap-3" aria-label="Coordonnées">
            <div class="lh-panel lh-contact-info">
                <span class="lh-contact-icone" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                <div>
                    <p class="fw-bold mb-0">Nous appeler</p>
                    <a href="tel:+332XXXXXXXX">02 XX XX XX XX</a>
                </div>
            </div>
            <div class="lh-panel lh-contact-info">
                <span class="lh-contact-icone" aria-hidden="true"><img src="<?= esc(icon_url('interface/pin'), 'attr') ?>" alt="" width="18" height="18"></span>
                <div>
                    <p class="fw-bold mb-0">Nous trouver</p>
                    <p class="mb-0">IUT du Havre, rue Boris Vian</p>
                </div>
            </div>
            <div class="lh-panel lh-contact-info d-block">
                <p class="fw-bold mb-2">Suivez-nous</p>
                <div class="d-flex gap-2 mb-2">
                    <?= component('bouton_icone', ['icon' => 'reseaux/insta', 'label' => 'Instagram', 'variant' => 'small', 'href' => '#', 'class' => 'lh-contact-reseau']) ?>
                    <?= component('bouton_icone', ['icon' => 'reseaux/share', 'label' => 'Partager', 'variant' => 'small', 'href' => '#', 'class' => 'lh-contact-reseau']) ?>
                    <?= component('bouton_icone', ['icon' => 'reseaux/mail', 'label' => 'Nous écrire', 'variant' => 'small', 'href' => 'mailto:contact@lehavre-et-moi.fr', 'class' => 'lh-contact-reseau']) ?>
                </div>
                <p class="lh-script lh-contact-slogan mb-0">Le Havre à portée de main&nbsp;!</p>
            </div>
        </aside>
    </div>
</div>
<?= $this->endSection() ?>
