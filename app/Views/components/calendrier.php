<?php
/**
 * Calendrier d'un mois : les jours avec événement sont des liens vers la liste du jour.
 *
 * @var DateTimeImmutable      $mois            Premier jour du mois affiché
 * @var list<string>           $joursEvenements Jours avec événement (Y-m-d)
 * @var DateTimeImmutable|null $jour            Jour sélectionné
 * @var string                 $adresse         Page des événements, qui reçoit ?mois=, ?jour= et ?periode=
 * @var string|null            $periode         Filtre conservé en changeant de mois
 */
$formater = static fn (DateTimeImmutable $date, string $format): string => IntlDateFormatter::formatObject($date, $format, 'fr_FR');
$lienMois = static fn (string $decalage): string => $adresse . '?' . http_build_query(array_filter([
    'periode' => $periode ?? null,
    'jour'    => ! empty($jour) ? $jour->format('Y-m-d') : null,
    'mois'    => $mois->modify($decalage)->format('Y-m'),
]));
$aujourdhui = date('Y-m-d');
$choisi     = ! empty($jour) ? $jour->format('Y-m-d') : null;
$vides      = (int) $mois->format('N') - 1; // cases avant le 1er (semaine commençant le lundi)
$nombre     = (int) $mois->format('t');
?>
<section class="lh-panel lh-calendrier" aria-labelledby="calendrier-mois">
    <div class="lh-calendrier-entete">
        <h2 id="calendrier-mois"><?= esc(mb_convert_case($formater($mois, 'LLLL y'), MB_CASE_TITLE)) ?></h2>
        <a href="<?= esc($lienMois('-1 month'), 'attr') ?>" aria-label="Mois précédent"><i class="bi bi-chevron-left" aria-hidden="true"></i></a>
        <a href="<?= esc($lienMois('+1 month'), 'attr') ?>" aria-label="Mois suivant"><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
    </div>
    <table>
        <thead>
            <tr>
                <?php foreach (['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'] as $nomJour): ?>
                <th scope="col"><abbr title="<?= $nomJour ?>"><?= $nomJour[0] ?></abbr></th>
                <?php endforeach ?>
            </tr>
        </thead>
        <tbody>
            <?php for ($debutSemaine = 1 - $vides; $debutSemaine <= $nombre; $debutSemaine += 7): ?>
            <tr>
                <?php for ($n = $debutSemaine; $n < $debutSemaine + 7; $n++): ?>
                <td>
                    <?php if ($n >= 1 && $n <= $nombre): ?>
                    <?php
                    $date    = $mois->modify('+' . ($n - 1) . ' days');
                    $cle     = $date->format('Y-m-d');
                    $classes = trim(($cle === $aujourdhui ? 'est-aujourdhui ' : '') . ($cle === $choisi ? 'est-choisi' : ''));
                    ?>
                    <?php if (in_array($cle, $joursEvenements, true)): ?>
                    <a class="<?= $classes ?>" href="<?= esc($adresse . '?jour=' . $cle, 'attr') ?>" aria-label="Événements du <?= esc($formater($date, 'd MMMM y')) ?>"<?= $cle === $choisi ? ' aria-current="date"' : '' ?>><?= $n ?></a>
                    <?php else: ?>
                    <span class="<?= $classes ?>"><?= $n ?></span>
                    <?php endif ?>
                    <?php endif ?>
                </td>
                <?php endfor ?>
            </tr>
            <?php endfor ?>
        </tbody>
    </table>
    <p class="lh-calendrier-legende"><span>Événement</span><span>Aujourd’hui</span></p>
</section>
