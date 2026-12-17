<?php

namespace App\Controllers;

use App\Models\ActiviteModele;
use App\Services\CatalogueService;
use App\Models\AvisActiviteModele;

/**
 * Catalogue des activités : liste filtrable (/activites?categorie=nature&prix=gratuit) et fiche détaillée.
 */
class Activites extends BaseController
{
    public function index(): string
    {
        $parametres = (array) $this->request->getGet();
        $catalogue = $this->recupererCatalogue($parametres);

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

    public function ajoutCommentaire($idActivite)
    {
        $avisModele = new AvisActiviteModele();

        // Récupération de l'utilisateur connecté
        $idUtilisateur = session()->get('id_utilisateur');

        // Vérifier que l'utilisateur est connecté
        if (!$idUtilisateur) {
            return redirect()->to('/connexion')
                ->with('error', 'Vous devez être connecté pour commenter.');
        }

        // Récupération des données POST
        $note = $this->request->getPost('note');
        $commentaire = $this->request->getPost('commentaire');

        // Vérification de la note
        if (!is_numeric($note) || $note < 1 || $note > 5 || (int)$note != $note) {
            return redirect()->back()->with('error', 'Note invalide.');
        }

        // Vérification du commentaire
        if (empty(trim($commentaire))) {
            return redirect()->back()->with('error', 'Le commentaire est obligatoire.');
        }

        // Insertion de l'avis
        $avisModele->insert([
            'id_utilisateur' => $idUtilisateur,
            'id_activite'    => $idActivite,
            'note'           => $note,
            'commentaire'    => trim($commentaire),
            'date_avis'      => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Votre avis a été ajouté.');
    }

    public function show(int $id): string
    {
        return $this->page('activites/show', 'Activité', 'activites', ['id' => $id]);
    }
}
