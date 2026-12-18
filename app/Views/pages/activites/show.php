<?php
/**
 * Fiche d'une activité.
 *
 * @var array      $activite   Ligne de ActiviteModele::fiche()
 * @var list<array> $avis      Lignes de avis_activite ; « nom » (auteur) affiché s'il est fourni
 * @var float      $moyenne    Note moyenne sur 5
 * @var int        $nombreAvis
 * @var bool       $estFavori  Activité en favori de l'utilisateur connecté
 */
$estFavori ??= false;

$id       = (int) $activite['id_activite'];
$adresse  = trim((string) ($activite['adresse'] ?? ''));
$site     = preg_match('#^https?://#i', (string) ($activite['lien'] ?? '')) === 1 ? $activite['lien'] : null;
$pmr      = in_array($activite['acces_pmr'] ?? null, [true, 1, '1', 't', 'true'], true);
$maps     = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($adresse);
$connecte = session('connecte') === true;

// Avis de l'utilisateur connecté en premier, puis les plus récents
$estMien = static fn (array $ligne): bool => $connecte && (int) $ligne['id_utilisateur'] === (int) session('user_id');
usort($avis, static fn (array $a, array $b): int => [$estMien($b), (string) $b['date_avis']] <=> [$estMien($a), (string) $a['date_avis']]);
$mesAvis = array_filter($avis, $estMien);
$dateAvis = static fn (string $date): string => IntlDateFormatter::formatObject(new DateTime($date), 'd MMMM y', 'fr_FR');

// [icône, libellé, valeur, lien externe]
$infos = array_filter([
    ['geo-alt', 'Adresse', $adresse ?: 'Non renseignée', $adresse !== '' ? $maps : null],
    ['clock', 'Horaires', $activite['text_horaire'] ?: 'Non renseignés', null],
    ['currency-euro', 'Tarif', $activite['tarif'], null],
    ['bus-front', 'Transports', $activite['acces_transport'] ?: 'Non renseignés', null],
    ['universal-access', 'Accessibilité', $pmr ? 'Accès PMR' : 'Non renseignée', null],
    $site !== null ? ['link-45deg', 'Site officiel', preg_replace('#^www\.#i', '', (string) parse_url($site, PHP_URL_HOST)), $site] : null,
]);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/communaute.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/fiche_activite.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-lh flex-grow-1">
    <div class="lh-container lh-fiche">
        <nav aria-label="Fil d’Ariane">
            <ol class="lh-fiche-ariane">
                <li><a href="<?= site_url('/') ?>">Accueil</a></li>
                <li><a href="<?= site_url('activites') ?>">Activités</a></li>
                <li aria-current="page"><?= esc($activite['nom']) ?></li>
            </ol>
        </nav>

        <img class="lh-fiche-image" src="<?= esc($activite['image'], 'attr') ?>" alt="">

        <div class="lh-fiche-grille">
            <div class="lh-fiche-entete">
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($activite['categories'] as $categorie): ?>
                    <?= component('badge', ['label' => $categorie]) ?>
                    <?php endforeach ?>
                    <?php if ($activite['tarif'] === 'Gratuit'): ?><?= component('badge', ['label' => 'Gratuit', 'variant' => 'free']) ?><?php endif ?>
                </div>
                <h1><?= esc($activite['nom']) ?></h1>
                <p class="lh-fiche-note">
                    <?php if ($nombreAvis > 0): ?>
                    <img src="<?= esc(icon_url('interface/star'), 'attr') ?>" alt="" width="16" height="16">
                    <strong><span class="visually-hidden">Note : </span><?= number_format((float) $moyenne, 1, ',', '') ?><span class="visually-hidden"> sur 5</span></strong>
                    <a href="#avis">(<?= (int) $nombreAvis ?> avis)</a>
                    <?php else: ?>
                    <a href="#avis">Pas encore d’avis</a>
                    <?php endif ?>
                </p>
            </div>

            <aside class="lh-panel lh-fiche-infos" aria-label="Informations pratiques">
                <dl>
                    <?php foreach ($infos as [$icone, $libelle, $valeur, $lien]): ?>
                    <div class="lh-fiche-info">
                        <dt><i class="bi bi-<?= $icone ?>" aria-hidden="true"></i><?= esc($libelle) ?></dt>
                        <dd>
                            <?php if ($lien !== null): ?>
                            <a href="<?= esc($lien, 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc($valeur) ?><span class="visually-hidden"><?= $libelle === 'Adresse' ? ' (ouvrir dans Google Maps, nouvel onglet)' : ' (nouvel onglet)' ?></span></a>
                            <?php else: ?>
                            <?= esc($valeur) ?>
                            <?php endif ?>
                        </dd>
                    </div>
                    <?php endforeach ?>
                </dl>
                <?php // Enregistrement géré par app.js ?>
                <?= component('bouton', [
                    'label' => 'Ajouter aux favoris', 'labelActive' => 'Dans tes favoris',
                    'icon' => 'interface/heart-small', 'iconActive' => 'interface/heart-small-active',
                    'block' => true, 'class' => 'lh-fiche-favori',
                    'attrs' => [
                        'data-lh-favorite' => true,
                        'data-favori'      => 'Activite/' . $id,
                        'aria-pressed'     => $estFavori ? 'true' : 'false',
                        'aria-label'       => $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris',
                    ],
                ]) ?>
                <?= component('bouton', [
                    'label' => 'Voir sur la carte', 'variant' => 'secondary', 'block' => true, 'class' => 'mt-3',
                    'href' => site_url('carte') . '?q=' . rawurlencode($activite['nom']),
                ]) ?>
            </aside>

            <div class="lh-fiche-contenu">
                <?php if (! empty($activite['description'])): ?>
                <section>
                    <h2>Description</h2>
                    <p class="lh-fiche-description"><?= nl2br(esc($activite['description'])) ?></p>
                </section>
                <?php endif ?>

                <section id="avis">
                    <h2>Avis des étudiants</h2>
                    <div class="lh-fiche-avis">
                        <?php if ($avis === []): ?>
                        <p class="lh-panel mb-0">Aucun avis pour le moment. Partage le premier !</p>
                        <?php endif ?>
                        <?php foreach ($avis as $i => $ligne): $mien = $estMien($ligne) ?>
                        <?php if ($mien): ?><div class="lh-fiche-mon-avis"><?php endif ?>
                        <?= component('post_communaute', [
                            'type'   => 'avis',
                            'author' => ! empty($ligne['nom']) ? nom_court($ligne['nom']) : 'Étudiant',
                            'action' => '',
                            'meta'   => $dateAvis($ligne['date_avis']),
                            'avatar' => $i % 2 === 0 ? 'blue' : 'sun',
                            'rating' => (int) $ligne['note'],
                            'text'   => $ligne['commentaire'],
                            'headerAction' => $mien ? [
                                'label' => 'Supprimer',
                                'icon'  => 'interface/trash',
                                'class' => 'lh-btn-danger lh-fiche-supprimer',
                                'attrs' => ['aria-label' => 'Supprimer mon avis', 'data-bs-toggle' => 'modal', 'data-bs-target' => '#modal-avis-' . (int) $ligne['id_avis_activite']],
                            ] : null,
                        ]) ?>
                        <?php if ($mien): ?></div><?php endif ?>
                        <?php endforeach ?>
                    </div>

                    <?php if ($mesAvis !== []): ?>
                    <p class="text-muted-lh mt-3 mb-0">Tu as déjà publié un avis. Supprime-le pour en publier un nouveau.</p>
                    <?php elseif ($connecte): ?>
                    <form class="lh-panel lh-fiche-formulaire" method="post" action="<?= site_url('activites/' . $id . '/commPost') ?>">
                        <?= csrf_field() ?>
                        <h3>Donner mon avis</h3>
                        <fieldset class="lh-fiche-etoiles">
                            <legend class="form-label">Ta note</legend>
                            <?php for ($n = 1; $n <= 5; $n++): ?>
                            <label>
                                <input class="visually-hidden" type="radio" name="note" value="<?= $n ?>" required<?= old('note') === (string) $n ? ' checked' : '' ?>>
                                <img src="<?= esc(icon_url('interface/star'), 'attr') ?>" alt="" width="28" height="28">
                                <span class="visually-hidden"><?= $n ?> sur 5</span>
                            </label>
                            <?php endfor ?>
                        </fieldset>
                        <?= component('formulaire/champ', [
                            'name'        => 'commentaire',
                            'label'       => 'Ton commentaire (facultatif)',
                            'type'        => 'textarea',
                            'placeholder' => 'Partage ton expérience : ambiance, prix, conseils pour les autres étudiants…',
                            'attrs'       => ['rows' => 4],
                        ]) ?>
                        <?= component('bouton', ['label' => 'Publier mon avis', 'type' => 'submit']) ?>
                    </form>
                    <?php else: ?>
                    <div class="lh-panel lh-fiche-formulaire lh-fiche-connexion">
                        <div>
                            <h3>Donner mon avis</h3>
                            <p class="text-muted-lh mb-0">Connecte-toi pour noter et commenter cette activité.</p>
                        </div>
                        <?= component('bouton', ['label' => 'Se connecter', 'href' => site_url('connexion') . '?retour=' . rawurlencode('/activites/' . $id)]) ?>
                    </div>
                    <?php endif ?>
                </section>
            </div>
        </div>
    </div>
</div>

<?php foreach ($mesAvis as $ligne): $idAvis = (int) $ligne['id_avis_activite'] ?>
<div class="modal fade" id="modal-avis-<?= $idAvis ?>" tabindex="-1" aria-labelledby="t-modal-avis-<?= $idAvis ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= site_url('activites/' . $id . '/avis/' . $idAvis . '/supprimer') ?>">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h2 class="modal-title h3 fw-bold" id="t-modal-avis-<?= $idAvis ?>">Supprimer ton avis ?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted-lh mb-0">Ta note et ton commentaire seront supprimés définitivement.</p>
            </div>
            <div class="modal-footer">
                <?= component('bouton', ['label' => 'Annuler', 'variant' => 'secondary', 'attrs' => ['data-bs-dismiss' => 'modal']]) ?>
                <?= component('bouton', ['label' => 'Supprimer', 'variant' => 'secondary', 'type' => 'submit', 'class' => 'lh-btn-danger']) ?>
            </div>
        </form>
    </div>
</div>
<?php endforeach ?>
<?= $this->endSection() ?>
