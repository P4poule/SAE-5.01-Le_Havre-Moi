<?php
namespace App\Controllers;

use App\Models\FavoriActiviteModele;
use App\Models\FavoriBonPlanModele;
use App\Models\FavoriEvenementModele;

class Favoris extends BaseController
{
    /**
     * Retourne le modèle et la colonne correspondant au type de favori.
     */
    private function getModele($type)
    {
        $modeles = [
            'Activite' => [
                'modele' => new FavoriActiviteModele(),
                'colonne' => 'id_activite'
            ],
            'BonPlan' => [
                'modele' => new FavoriBonPlanModele(),
                'colonne' => 'id_bon_plan'
            ],
            'Evenement' => [
                'modele' => new FavoriEvenementModele(),
                'colonne' => 'id_evenement'
            ]
        ];

        return $modeles[$type] ?? null;
    }

    /**
     * Ajouter un favori.
     */
    public function ajouter($type, $idUtilisateur, $idFavori)
    {
        $config = $this->getModele($type);

        if ($config === null) {
            return redirect()->back()
                ->with('error', 'Type de favori invalide.');
        }

        $modele = $config['modele'];
        $colonne = $config['colonne'];

        // Vérifier si le favori existe déjà
        $existant = $modele
            ->where('id_utilisateur', $idUtilisateur)
            ->where($colonne, $idFavori)
            ->first();

        // Ajouter uniquement s'il n'existe pas
        if (!$existant) {
            $modele->insert([
                'id_utilisateur' => $idUtilisateur,
                $colonne => $idFavori
            ]);
        }

        return redirect()->back();
    }

    /**
     * Retirer un favori.
     */
    public function retirer($type, $idUtilisateur, $idFavori)
    {
        $config = $this->getModele($type);

        if ($config === null) {
            return redirect()->back()
                ->with('error', 'Type de favori invalide.');
        }

        $modele = $config['modele'];
        $colonne = $config['colonne'];

        // Supprimer le favori correspondant
        $modele
            ->where('id_utilisateur', $idUtilisateur)
            ->where($colonne, $idFavori)
            ->delete();

        return redirect()->back();
    }
}
