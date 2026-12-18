<?php

namespace App\Traits;

use App\Models\ModeleBase;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Security\Exceptions\SecurityException;

/**
 * Avis et favori d'une fiche (activité, événement, bon plan), communs aux trois contrôleurs.
 * $colonne : clé de l'élément dans les tables d'avis et de favoris (ex. 'id_activite').
 */
trait GestionAvis
{
    /** Données de la fiche : avis avec le nom de leur auteur, note moyenne, nombre d'avis et favori de l'utilisateur. */
    private function donneesAvis(ModeleBase $avisModele, ModeleBase $favoriModele, string $colonne, int $id): array
    {
        $table = $avisModele->getTable();

        return [
            'avis' => $avisModele->select($table . '.*, ' . $table . '.' . $avisModele->primaryKey . ' AS id_avis, utilisateur.nom')
                ->join('utilisateur', 'utilisateur.id_utilisateur = ' . $table . '.id_utilisateur')
                ->where($colonne, $id)->findAll(),
            'moyenne'    => $avisModele->getNoteMoyenne($id),
            'nombreAvis' => $avisModele->getNombreAvis($id),
            'estFavori'  => session('connecte') === true
                && $favoriModele->where('id_utilisateur', (int) session('user_id'))->where($colonne, $id)->countAllResults() > 0,
        ];
    }

    /**
     * Identifiants des éléments en favori de l'utilisateur connecté (cœur plein dans les listes), vide pour un visiteur.
     *
     * @return list<int>
     */
    private function idsFavoris(ModeleBase $favoriModele, string $colonne): array
    {
        if (session('connecte') !== true) {
            return [];
        }

        return array_map('intval', array_column(
            $favoriModele->select($colonne)->where('id_utilisateur', (int) session('user_id'))->findAll(),
            $colonne
        ));
    }

    /** Publie l'avis de l'utilisateur connecté : note obligatoire, commentaire facultatif, un seul avis par élément. */
    private function publierAvis(ModeleBase $avisModele, string $colonne, int $id): RedirectResponse
    {
        $idUtilisateur = (int) session('user_id');
        if ($idUtilisateur === 0) {
            return redirect()->to(site_url('connexion'))->with('error', 'Connecte-toi pour donner ton avis.');
        }
        if (! $this->jetonValide()) {
            return redirect()->back()->withInput()->with('error', 'Session expirée, réessaie.');
        }

        $note        = $this->request->getPost('note');
        $commentaire = trim((string) $this->request->getPost('commentaire'));
        if (! in_array($note, ['1', '2', '3', '4', '5'], true)) {
            return redirect()->back()->withInput()->with('error', 'Note invalide.');
        }
        if ($avisModele->where('id_utilisateur', $idUtilisateur)->where($colonne, $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'Tu as déjà publié un avis.');
        }

        $avisModele->insert([
            'id_utilisateur' => $idUtilisateur,
            $colonne         => $id,
            'note'           => (int) $note,
            'commentaire'    => $commentaire !== '' ? $commentaire : null,
            'date_avis'      => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Ton avis a été publié.');
    }

    /** Supprime un avis, uniquement s'il appartient à l'utilisateur connecté. */
    private function supprimerAvis(ModeleBase $avisModele, string $colonne, int $id, int $idAvis): RedirectResponse
    {
        if (! $this->jetonValide()) {
            return redirect()->back()->with('error', 'Session expirée, réessaie.');
        }

        $avis = $avisModele->where($avisModele->primaryKey, $idAvis)
            ->where($colonne, $id)
            ->where('id_utilisateur', (int) session('user_id')) // jamais pris dans la requête
            ->first();
        if ($avis === null) {
            return redirect()->back()->with('error', 'Avis introuvable.');
        }

        $avisModele->delete($idAvis);

        return redirect()->back()->with('success', 'Ton avis a été supprimé.');
    }

    /** Le filtre CSRF global n'est pas activé : vérification ici, comme pour les favoris. */
    private function jetonValide(): bool
    {
        try {
            service('security')->verify($this->request);

            return true;
        } catch (SecurityException) {
            return false;
        }
    }
}
