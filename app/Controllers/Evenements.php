<?php

namespace App\Controllers;

use App\Models\EvenementModele;
use App\Services\CatalogueService;

/**
 * Événements étudiants du Havre : liste et fiche détaillée.
 */
class Evenements extends BaseController
{
    public function index(): string
    {
        $parametres = (array) $this->request->getGet();
        $catalogue = $this->recupererCatalogue($parametres);

        return $this->page('evenements/index', 'Événements', 'evenements', [
            'catalogue' => $catalogue,
            'filtres' => $parametres,
        ]);
    }

    /** Récupère les événements validés selon le mot-clé, le type et le prix. */
    private function recupererCatalogue(array $parametres): array
    {
        return (new CatalogueService())->filtrer(
            new EvenementModele(),
            $parametres,
            [
                'table' => 'evenement',
                'champs_recherche' => ['evenement.nom', 'evenement.description'],
                'champ_prix' => 'evenement.prix',
                'jointures' => [
                    [
                        'table' => 'evenement_type',
                        'condition' => 'evenement_type.id_evenement = evenement.id_evenement',
                    ],
                    [
                        'table' => 'type_evenement',
                        'condition' => 'type_evenement.id_type_evenement = evenement_type.id_type_evenement',
                    ],
                ],
                'champ_categorie' => 'type_evenement.intitule_type',
            ]
        );
    }

    public function show(int $id): string
    {
        return $this->page('evenements/show', 'Événement', 'evenements', ['id' => $id]);
    }
}
