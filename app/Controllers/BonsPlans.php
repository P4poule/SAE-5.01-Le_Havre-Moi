<?php

namespace App\Controllers;

use App\Models\BonPlanModele;
use App\Services\CatalogueService;

/**
 * Bons plans : offres, réductions et activités gratuites pour les étudiants.
 */
class BonsPlans extends BaseController
{
    public function index(): string
    {
        $parametres = (array) $this->request->getGet();
        $catalogue = $this->recupererCatalogue($parametres);

        return $this->page('bons_plans/index', 'Bons plans', 'bons-plans', [
            'catalogue' => $catalogue,
            'filtres' => $parametres,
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

    public function show(int $id): string
    {
        return $this->page('bons_plans/show', 'Bon plan', 'bons-plans', ['id' => $id]);
    }
}
