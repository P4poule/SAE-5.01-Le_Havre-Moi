<section class="lh-carte-proximite" aria-labelledby="titre-resultats">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 mb-2">
        <h2 class="h3" id="titre-resultats">Activités</h2>
        <span class="small text-muted-lh" id="compteur-activites" role="status"></span>
    </div>

    <ul class="list-unstyled mb-0" id="resultats-carte">
        <?php foreach ($activites as $activite): ?>
            <?php
            $prix = $activite['prix'] === null ? null : (float) $activite['prix'];
            $tarif = match (true) {
                $prix === null => 'Tarif non renseigné',
                $prix === 0.0 => null, // badge « Gratuit » de la charte
                default => rtrim(rtrim(number_format($prix, 2, ',', ' '), '0'), ',') . ' €',
            };
            $image = $activite['image'];
            $destination = site_url('activites/' . $activite['id_activite']);
            $transport = $activite['acces_transport'] ?? '';
            $pmr = in_array($activite['acces_pmr'] ?? null, [true, 1, '1', 't', 'true'], true);
            ?>
            <li class="lh-panel position-relative p-3 mb-2"
                data-lieu-id="<?= esc((string) $activite['id_lieu'], 'attr') ?>"
                data-coordonnees-url="<?= esc(site_url('api/activites/' . $activite['id_activite'] . '/coordonnees'), 'attr') ?>"
                data-latitude="<?= esc((string) ($activite['latitude'] ?? ''), 'attr') ?>"
                data-longitude="<?= esc((string) ($activite['longitude'] ?? ''), 'attr') ?>"
                data-adresse="<?= esc($activite['adresse'] ?? '', 'attr') ?>"
                data-prix="<?= esc((string) $prix, 'attr') ?>"
                data-categories="<?= esc(implode('|', $activite['categories']), 'attr') ?>"
                data-transport="<?= esc($transport, 'attr') ?>" data-pmr="<?= (int) $pmr ?>">
                <h3 class="fs-6 fw-bold mb-1">
                    <button type="button" class="lh-ouvrir-apercu stretched-link" aria-haspopup="dialog">
                        <?= esc($activite['nom']) ?>
                    </button>
                </h3>
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <?php foreach ($activite['categories'] as $categorie): ?>
                        <?= component('badge', ['label' => $categorie]) ?>
                    <?php endforeach ?>
                    <?php if ($tarif === null): ?>
                        <?= component('badge', ['label' => 'Gratuit', 'variant' => 'free']) ?>
                    <?php else: ?>
                        <span class="small fw-semibold"><?= esc($tarif) ?></span>
                    <?php endif ?>
                </div>
                <?php foreach ([$activite['adresse'] ?? null, $activite['text_horaire']] as $info): ?>
                    <?php if ($info): ?>
                        <p class="small text-muted-lh mt-1 mb-0"><?= esc($info) ?></p>
                    <?php endif ?>
                <?php endforeach ?>
                <template>
                    <article class="lh-apercu">
                        <a class="lh-apercu-image" href="<?= esc($destination, 'attr') ?>">
                            <img src="<?= esc($image, 'attr') ?>" alt="Voir <?= esc($activite['nom'], 'attr') ?> dans les activités">
                        </a>
                        <div>
                            <strong class="d-block"><?= esc($activite['nom']) ?></strong>
                            <span class="d-block text-muted-lh"><?= esc($tarif ?? 'Gratuit') ?></span>
                            <a href="<?= esc($destination, 'attr') ?>">Voir la fiche</a>
                        </div>
                    </article>
                </template>
            </li>
        <?php endforeach ?>
    </ul>
    <p id="aucun-resultat" class="lh-panel p-3" hidden>Aucune activité ne correspond à ces critères.</p>
    <dialog class="lh-dialogue-activite" aria-label="Aperçu de l’activité">
        <form method="dialog" class="text-end">
            <button type="submit" class="btn-close" aria-label="Fermer"></button>
        </form>
        <div class="lh-dialogue-contenu"></div>
    </dialog>
</section>
