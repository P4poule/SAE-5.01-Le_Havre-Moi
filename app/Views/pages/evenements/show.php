<?php
/**
 * Fiche d'un événement (mise en page : partials/fiche).
 * Avis et favori : GestionAvis::donneesAvis().
 *
 * @var array $evenement Ligne de EvenementModele::fiche()
 */
$site   = lien_externe($evenement['lien']);
$badges = array_map(static fn (string $type): array => [$type, 'category'], $evenement['types']);
if ($evenement['prix'] !== null) {
    $badges[] = [$evenement['tarif'], $evenement['tarif'] === 'Gratuit' ? 'free' : 'sun'];
}

// « Samedi 21 novembre 2026, de 20h30 à 2h00 » ou, au-delà de 24 h, « Du 21 novembre 2026 à 10h00 au 23 novembre 2026 à 19h00 »
$formater = static fn (DateTime $date, string $format): string => IntlDateFormatter::formatObject($date, $format, 'fr_FR');
$debut    = $evenement['date_debut'] ? new DateTime($evenement['date_debut']) : null;
$fin      = $evenement['date_fin'] ? new DateTime($evenement['date_fin']) : null;
if ($debut === null) {
    $dates = 'Non renseignés';
} elseif ($fin !== null && $fin->getTimestamp() - $debut->getTimestamp() >= 86400) {
    $dates = 'Du ' . $formater($debut, "d MMMM y 'à' H'h'mm") . ' au ' . $formater($fin, "d MMMM y 'à' H'h'mm");
} else {
    $dates = ucfirst($formater($debut, 'EEEE d MMMM y')) . ($fin !== null
        ? ', de ' . $formater($debut, "H'h'mm") . ' à ' . $formater($fin, "H'h'mm")
        : ($debut->format('H:i') !== '00:00' ? ' à ' . $formater($debut, "H'h'mm") : '')); // minuit sans fin : heure non renseignée
}
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/communaute.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/fiche.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('partials/fiche', [
    'section'     => 'evenements',
    'rubrique'    => 'Événements',
    'designation' => 'cet événement',
    'typeFavori'  => 'Evenement',
    'idFiche'     => (int) $evenement['id_evenement'],
    'nom'         => $evenement['nom'],
    'image'       => $evenement['image'],
    'description' => $evenement['description'],
    'badges'      => $badges,
    'infos'       => [
        ['clock', 'Date et horaires', $dates, null],
        ['geo-alt', 'Lieu', $evenement['adresse'] ?: 'Non renseigné', lien_maps($evenement['adresse'])],
        ['currency-euro', 'Tarif', $evenement['tarif'], null],
        ['bus-front', 'Transports', $evenement['acces_transport'] ?: 'Non renseignés', null],
        ['universal-access', 'Accessibilité', est_vrai($evenement['acces_pmr']) ? 'Accès PMR' : 'Non renseignée', null],
    ],
    'boutons'     => $site !== null
        ? [['label' => 'Billetterie – site officiel', 'href' => $site, 'attrs' => ['target' => '_blank', 'rel' => 'noopener noreferrer']]]
        : [],
    'avis'        => $avis,
    'moyenne'     => $moyenne,
    'nombreAvis'  => $nombreAvis,
    'estFavori'   => $estFavori,
], ['saveData' => false]) ?>
<?= $this->endSection() ?>
