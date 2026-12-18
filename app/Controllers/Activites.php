<?php

namespace App\Controllers;

use App\Models\ActiviteModele;
use App\Models\FavoriActiviteModele;
use App\Services\CatalogueService;
use App\Models\AvisActiviteModele;
use App\Traits\GestionAvis;

/**
 * Catalogue des activités : liste filtrable (/activites?categorie=nature&prix=gratuit) et fiche détaillée.
 */
class Activites extends BaseController
{
    use GestionAvis;

    public function index(): string
    {
        $parametres = (array) $this->request->getGet();
        // Filtrage (mot-clé, catégorie, prix) par le service, puis lieu, catégories et note par le modèle
        $ids = array_map('intval', array_column($this->recupererCatalogue($parametres), 'id_activite'));
        $catalogue = (new ActiviteModele())->pourCatalogue($ids);

        // Activités déjà en favori de l'utilisateur connecté (cœur plein sur les cartes)
        $idsFavoris = session('connecte') === true
            ? array_map('intval', array_column((new FavoriActiviteModele())->select('id_activite')
                ->where('id_utilisateur', (int) session('user_id'))->findAll(), 'id_activite'))
            : [];

        return $this->page('activites/index', 'Activités', 'activites', [
            'idsFavoris' => $idsFavoris,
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

    public function ajoutCommentaire(int $id)
    {
        return $this->publierAvis(new AvisActiviteModele(), 'id_activite', $id);
    }

    public function supprimerCommentaire(int $id, int $idAvis)
    {
        return $this->supprimerAvis(new AvisActiviteModele(), 'id_activite', $id, $idAvis);
    }

    public function show(int $id): string
    {
        $activite = (new ActiviteModele())->fiche($id);

        if ($activite === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Activité introuvable.');
        }

        return $this->page('activites/show', $activite['nom'], 'activites', ['activite' => $activite]
            + $this->donneesAvis(new AvisActiviteModele(), new FavoriActiviteModele(), 'id_activite', $id));
    }
}
