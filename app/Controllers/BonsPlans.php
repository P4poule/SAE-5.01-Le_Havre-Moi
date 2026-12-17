<?php

namespace App\Controllers;

use App\Models\BonPlanModele;
use App\Services\CatalogueService;
use App\Models\AvisBonPlanModele;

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

    public function ajoutCommentaire($idBonPlan)
    {
        $avisModele = new AvisBonPlanModele();

        // Récupération de l'utilisateur connecté
        $idUtilisateur = session()->get('id_utilisateur');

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
            'id_bon_plan'    => $idBonPlan,
            'note'           => $note,
            'commentaire'    => trim($commentaire),
            'date_avis'      => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Votre avis a été ajouté.');
    }

    public function show(int $id): string
    {
        return $this->page('bons_plans/show', 'Bon plan', 'bons-plans', ['id' => $id]);
    }
}
