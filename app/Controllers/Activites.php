<?php

namespace App\Controllers;

use App\Models\ActiviteModele;
use App\Services\CatalogueService;

/**
 * Catalogue des activités : liste filtrable (/activites?categorie=nature&prix=gratuit) et fiche détaillée.
 */
class Activites extends BaseController
{
    public function index(): string
    {
        $parametres = (array) $this->request->getGet();
        // Filtrage (mot-clé, catégorie, prix) par le service, puis lieu, catégories et note par le modèle
        $ids = array_map('intval', array_column($this->recupererCatalogue($parametres), 'id_activite'));
        $catalogue = (new ActiviteModele())->pourCatalogue($ids);

        return $this->page('activites/index', 'Activités', 'activites', [
            'catalogue' => $catalogue,
            'filtres' => $parametres,
        ]);
    }

    /** Récupère les activités validées selon le mot-clé, la catégorie et le prix. */
    private function recupererCatalogue(array $parametres): array
    {
        return (new CatalogueService())->filtrer(
            new ActiviteModele(),
            $parametres,
            [
                'table' => 'activite',
                'champs_recherche' => ['activite.nom', 'activite.description'],
                'champ_prix' => 'activite.prix',
                'jointures' => [
                    [
                        'table' => 'activite_categorie',
                        'condition' => 'activite_categorie.id_activite = activite.id_activite',
                    ],
                ],
                'champ_categorie' => 'activite_categorie.intitule_categorie',
            ]
        );
    }

    public function show(int $id): string
    {
        $activite = (new ActiviteModele())->fiche($id);
        if ($activite === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Activité introuvable.');
        }

        return $this->page('activites/show', $activite['nom'], 'activites', ['activite' => $activite]);
    }
}
