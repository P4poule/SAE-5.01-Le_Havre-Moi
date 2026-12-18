<?php

namespace App\Controllers;

use App\Models\BonPlanModele;
use App\Models\FavoriBonPlanModele;
use App\Services\CatalogueService;
use App\Models\AvisBonPlanModele;
use App\Traits\GestionAvis;

/**
 * Bons plans : offres, réductions et activités gratuites pour les étudiants.
 */
class BonsPlans extends BaseController
{
    use GestionAvis;

    public function index(): string
    {
        $parametres = (array) $this->request->getGet();
        $ids = array_map('intval', array_column($this->recupererCatalogue($parametres), 'id_bon_plan'));
        $catalogue = (new BonPlanModele())->pourCatalogue($ids);

        // ?offre=gratuit ou ?offre=reduction (les bons plans n'ont pas de catégorie en base)
        $offre = $parametres['offre'] ?? null;
        if ($offre === 'gratuit') {
            $catalogue = array_filter($catalogue, static fn (array $b): bool => $b['tarif'] === 'Gratuit');
        } elseif ($offre === 'reduction') {
            $catalogue = array_filter($catalogue, static fn (array $b): bool => $b['remise'] !== null);
        } else {
            $offre = null;
        }

        return $this->page('bons_plans/index', 'Bons plans', 'bons-plans', [
            'catalogue'  => $catalogue,
            'offre'      => $offre,
            'idsFavoris' => $this->idsFavoris(new FavoriBonPlanModele(), 'id_bon_plan'),
        ]);
    }

    /** Récupère les bons plans validés selon le mot-clé et le nouveau prix. */
    private function recupererCatalogue(array $parametres): array
    {
        return (new CatalogueService())->filtrer(
            new BonPlanModele(),
            $parametres,
            [
                'table' => 'bon_plan',
                'champs_recherche' => ['bon_plan.nom_bon_plan', 'bon_plan.description'],
                'champ_prix' => 'bon_plan.nouveau_prix',
            ]
        );
    }

    public function ajoutCommentaire(int $id)
    {
        return $this->publierAvis(new AvisBonPlanModele(), 'id_bon_plan', $id);
    }

    public function supprimerCommentaire(int $id, int $idAvis)
    {
        return $this->supprimerAvis(new AvisBonPlanModele(), 'id_bon_plan', $id, $idAvis);
    }

    public function show(int $id): string
    {
        $bonPlan = (new BonPlanModele())->fiche($id);

        if ($bonPlan === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Bon plan introuvable.');
        }

        return $this->page('bons_plans/show', $bonPlan['nom'], 'bons-plans', ['bonPlan' => $bonPlan]
            + $this->donneesAvis(new AvisBonPlanModele(), new FavoriBonPlanModele(), 'id_bon_plan', $id));
    }
}
