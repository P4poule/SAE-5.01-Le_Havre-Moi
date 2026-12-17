<?php
namespace App\Controllers;

use App\Models\FavoriActiviteModele;
use App\Models\FavoriBonPlanModele;
use App\Models\FavoriEvenementModele;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Security\Exceptions\SecurityException;

/**
 * Ajout et retrait d'un favori pour l'utilisateur connecté (POST + jeton CSRF).
 * En AJAX : réponse JSON avec le nouveau jeton CSRF ({ok, csrf} ou {message, csrf}) ; sinon retour à la page précédente.
 */
class Favoris extends BaseController
{
    /**
     * Retourne le modèle, la colonne et la table de l'élément correspondant au type de favori.
     */
    private function getModele($type)
    {
        $modeles = [
            'Activite' => [
                'modele' => new FavoriActiviteModele(),
                'colonne' => 'id_activite',
                'table' => 'activite',
            ],
            'BonPlan' => [
                'modele' => new FavoriBonPlanModele(),
                'colonne' => 'id_bon_plan',
                'table' => 'bon_plan',
            ],
            'Evenement' => [
                'modele' => new FavoriEvenementModele(),
                'colonne' => 'id_evenement',
                'table' => 'evenement',
            ]
        ];

        return $modeles[$type] ?? null;
    }

    /**
     * Ajouter un favori.
     */
    public function ajouter($type, $idFavori)
    {
        return $this->traiter($type, (int) $idFavori, true);
    }

    /**
     * Retirer un favori.
     */
    public function retirer($type, $idFavori)
    {
        return $this->traiter($type, (int) $idFavori, false);
    }

    private function traiter(string $type, int $idFavori, bool $ajout)
    {
        // Le filtre CSRF global n'est pas activé : vérification ici (le jeton est régénéré à chaque appel)
        try {
            service('security')->verify($this->request);
        } catch (SecurityException) {
            return $this->repondre(403, 'Session expirée, recharge la page.');
        }

        $config = $this->getModele($type);
        if ($config === null) {
            return $this->repondre(400, 'Type de favori invalide.');
        }

        $idUtilisateur = (int) session('user_id'); // jamais pris dans l'URL
        $modele = $config['modele'];
        $colonne = $config['colonne'];

        if ($ajout) {
            // L'élément doit exister (sinon erreur de clé étrangère)
            $existe = $modele->db->table($config['table'])->where($colonne, $idFavori)->countAllResults() > 0;
            if (! $existe) {
                return $this->repondre(404, 'Élément introuvable.');
            }

            // Ajouter uniquement s'il n'existe pas déjà
            $existant = $modele
                ->where('id_utilisateur', $idUtilisateur)
                ->where($colonne, $idFavori)
                ->first();

            if (! $existant) {
                $modele->insert([
                    'id_utilisateur' => $idUtilisateur,
                    $colonne => $idFavori
                ]);
            }
        } else {
            $modele
                ->where('id_utilisateur', $idUtilisateur)
                ->where($colonne, $idFavori)
                ->delete();
        }

        return $this->repondre(200);
    }

    private function repondre(int $statut, ?string $erreur = null)
    {
        if ($this->request->isAJAX()) {
            $corps = $erreur === null ? ['ok' => true] : ['message' => $erreur];

            return $this->response->setStatusCode($statut)->setJSON($corps + ['csrf' => csrf_hash()]);
        }

        $redirection = redirect()->back();

        return $erreur === null ? $redirection : $redirection->with('error', $erreur);
    }
}
