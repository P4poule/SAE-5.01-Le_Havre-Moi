<?php
/**
 * Fiche d'une activité (mise en page : partials/fiche).
 * Avis et favori : GestionAvis::donneesAvis().
 *
 * @var array $activite Ligne de ActiviteModele::fiche()
 */
$site   = lien_externe($activite['lien'] ?? null);
$badges = array_map(static fn (string $categorie): array => [$categorie, 'category'], $activite['categories']);
if ($activite['tarif'] === 'Gratuit') {
    $badges[] = ['Gratuit', 'free'];
}
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/communaute.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/fiche.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('partials/fiche', [
    'section'     => 'activites',
    'rubrique'    => 'Activités',
    'designation' => 'cette activité',
    'typeFavori'  => 'Activite',
    'idFiche'     => (int) $activite['id_activite'],
    'nom'         => $activite['nom'],
    'image'       => $activite['image'],
    'description' => $activite['description'],
    'badges'      => $badges,
    'infos'       => array_filter([
        ['geo-alt', 'Adresse', $activite['adresse'] ?: 'Non renseignée', lien_maps($activite['adresse'])],
        ['clock', 'Horaires', $activite['text_horaire'] ?: 'Non renseignés', null],
        ['currency-euro', 'Tarif', $activite['tarif'], null],
        ['bus-front', 'Transports', $activite['acces_transport'] ?: 'Non renseignés', null],
        ['universal-access', 'Accessibilité', est_vrai($activite['acces_pmr']) ? 'Accès PMR' : 'Non renseignée', null],
        $site !== null ? ['link-45deg', 'Site officiel', parse_url($site, PHP_URL_HOST), $site] : null,
    ]),
    'boutons'     => [['label' => 'Voir sur la carte', 'href' => site_url('carte') . '?q=' . rawurlencode($activite['nom'])]],
    'avis'        => $avis,
    'moyenne'     => $moyenne,
    'nombreAvis'  => $nombreAvis,
    'estFavori'   => $estFavori,
], ['saveData' => false]) ?>
<?= $this->endSection() ?>
