<?php
/**
 * Fiche d'un bon plan (mise en page : partials/fiche).
 * Avis et favori : GestionAvis::donneesAvis().
 *
 * @var array $bonPlan Ligne de BonPlanModele::fiche()
 */
$site = lien_externe($bonPlan['lien']);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/communaute.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/fiche.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('partials/fiche', [
    'section'     => 'bons-plans',
    'rubrique'    => 'Bons plans',
    'designation' => 'ce bon plan',
    'typeFavori'  => 'BonPlan',
    'idFiche'     => (int) $bonPlan['id_bon_plan'],
    'nom'         => $bonPlan['nom'],
    'image'       => $bonPlan['image'],
    'description' => $bonPlan['description'],
    'badges'      => $bonPlan['remise'] !== null ? [['-' . $bonPlan['remise'] . ' %', 'promo']] : [],
    'prix'        => $bonPlan['nouveau_prix'] !== null ? [$bonPlan['tarif'], $bonPlan['ancienTarif']] : null,
    'infos'       => array_filter([
        ['currency-euro', 'Prix', $bonPlan['tarif'] . ($bonPlan['ancienTarif'] !== null ? ' au lieu de ' . $bonPlan['ancienTarif'] : ''), null],
        ! empty($bonPlan['abonnement_duree']) ? ['clock', 'Abonnement', $bonPlan['abonnement_duree'], null] : null,
        ! empty($bonPlan['auteur']) ? ['person', 'Proposé par', nom_court($bonPlan['auteur']), null] : null,
    ]),
    'boutonPrincipal' => $site !== null
        ? ['label' => 'Profiter de l’offre', 'variant' => 'sun', 'href' => $site, 'attrs' => ['target' => '_blank', 'rel' => 'noopener noreferrer']]
        : null,
    'avis'        => $avis,
    'moyenne'     => $moyenne,
    'nombreAvis'  => $nombreAvis,
    'estFavori'   => $estFavori,
], ['saveData' => false]) ?>
<?= $this->endSection() ?>
