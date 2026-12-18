<?php
/**
 * Événements : liste filtrée par période ou par jour, et calendrier.
 *
 * @var list<array>            $evenements      Lignes de EvenementModele::pourCatalogue()
 * @var string|null            $periode         'avenir' | 'semaine' | 'mois' | 'gratuits' (null si un jour est choisi)
 * @var DateTimeImmutable|null $jour
 * @var DateTimeImmutable      $mois            Mois du calendrier
 * @var list<string>           $joursEvenements
 * @var list<int>              $idsFavoris
 */
$onglets  = ['avenir' => 'À venir', 'semaine' => 'Cette semaine', 'mois' => 'Ce mois-ci', 'gratuits' => 'Gratuits'];
$formater = static fn (DateTimeImmutable $date, string $format): string => IntlDateFormatter::formatObject($date, $format, 'fr_FR');
$heure    = static fn (DateTimeImmutable $date): string => $date->format('G') . 'h' . ($date->format('i') !== '00' ? $date->format('i') : '');

// « 19h – 23h », « 20h30 », « Jusqu’au 9 janvier » au-delà de 24 h, rien si l'heure n'est pas connue (minuit)
$horaires = static function (?DateTimeImmutable $debut, ?DateTimeImmutable $fin) use ($formater, $heure): ?string {
    if ($debut === null) {
        return 'Date à venir';
    }
    if ($fin !== null && $fin->getTimestamp() - $debut->getTimestamp() >= 86400) {
        return 'Jusqu’au ' . $formater($fin, 'd MMMM');
    }
    if ($fin !== null) {
        return $heure($debut) . ' – ' . $heure($fin);
    }

    return $debut->format('H:i') !== '00:00' ? $heure($debut) : null;
};
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/evenements.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-lh py-5 flex-grow-1">
    <div class="lh-container">
        <h1>Événements</h1>
        <p class="lh-lead mt-1 mb-3">Ne rate rien de la vie étudiante au Havre !</p>

        <nav class="lh-onglets" aria-label="Filtrer les événements">
            <?php foreach ($onglets as $cle => $libelle): ?>
            <a href="<?= site_url('evenements') . ($cle !== 'avenir' ? '?periode=' . $cle : '') ?>"<?= $cle === $periode ? ' class="active" aria-current="page"' : '' ?>><?= $libelle ?></a>
            <?php endforeach ?>
        </nav>

        <div class="lh-evenements-grille">
            <section aria-labelledby="evenements-liste">
                <?php if ($jour !== null): ?>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <h2 class="h3 fw-bold" id="evenements-liste"><?= esc(ucfirst($formater($jour, 'EEEE d MMMM y'))) ?></h2>
                    <a href="<?= site_url('evenements') ?>">Tous les événements à venir</a>
                </div>
                <?php else: ?>
                <h2 class="visually-hidden" id="evenements-liste">Liste des événements</h2>
                <?php endif ?>
                <?php if ($evenements === []): ?>
                <p class="lh-panel p-4 mb-0">Aucun événement <?= $jour !== null ? 'ce jour-là' : 'pour le moment' ?>.</p>
                <?php endif ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($evenements as $evenement): ?>
                    <?php
                    $debut      = $evenement['date_debut'] ? new DateTimeImmutable($evenement['date_debut']) : null;
                    $fin        = $evenement['date_fin'] ? new DateTimeImmutable($evenement['date_fin']) : null;
                    $etiquettes = array_map(static fn (string $type): array => [$type, 'category'], $evenement['types']);
                    if ($evenement['prix'] !== null) {
                        $etiquettes[] = [$evenement['tarif'], $evenement['tarif'] === 'Gratuit' ? 'free' : 'category'];
                    }
                    ?>
                    <?= component('ligne_evenement', [
                        'title'      => $evenement['nom'],
                        'day'        => $debut?->format('d'),
                        'month'      => $debut !== null ? rtrim($formater($debut, 'MMM'), '.') : null,
                        'datetime'   => $debut?->format('Y-m-d'),
                        'place'      => $evenement['adresse'],
                        'hours'      => $horaires($debut, $fin),
                        'href'       => site_url('evenements/' . $evenement['id_evenement']),
                        'visuel'     => $evenement['image'],
                        'etiquettes' => $etiquettes,
                        'favoriId'   => (int) $evenement['id_evenement'],
                        'favorite'   => in_array((int) $evenement['id_evenement'], $idsFavoris, true),
                    ]) ?>
                    <?php endforeach ?>
                </div>
            </section>

            <?= component('calendrier', [
                'mois'            => $mois,
                'joursEvenements' => $joursEvenements,
                'jour'            => $jour,
                'periode'         => $periode !== 'avenir' ? $periode : null,
                'adresse'         => site_url('evenements'),
            ]) ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
