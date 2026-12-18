<?php

namespace App\Controllers;

use App\Models\EvenementModele;
use App\Services\CatalogueService;
use App\Services\GeocodageService;
use App\Models\AvisEvenementModele;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;
use Throwable;

/**
 * Événements étudiants du Havre : liste et fiche détaillée.
 */
class Evenements extends BaseController
{
    /** Géocode l'adresse d'un événement et renvoie les coordonnées en JSON. */
    public function coordonnees(int $id): ResponseInterface
    {
        $adresse = (new EvenementModele())->adresse($id);
        if ($adresse === null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['message' => 'Adresse introuvable pour cet événement.']);
        }

        try {
            $coordonnees = (new GeocodageService(service('curlrequest')))->coordonnees($adresse);
        } catch (RuntimeException $exception) {
            log_message('error', 'Erreur de géocodage événement : ' . $exception->getMessage());

            return $this->response
                ->setStatusCode(502)
                ->setJSON(['message' => 'Impossible de géocoder cette adresse pour le moment.']);
        } catch (Throwable $exception) {
            log_message('error', 'Erreur inattendue de géocodage événement : ' . $exception->getMessage());

            return $this->response
                ->setStatusCode(502)
                ->setJSON(['message' => 'Impossible de géocoder cette adresse pour le moment.']);
        }

        if ($coordonnees === null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['message' => 'Coordonnées introuvables pour cette adresse.']);
        }

        return $this->response->setJSON($coordonnees);
    }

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

    public function ajoutCommentaire($idEvenement)
    {
        $avisModele = new AvisEvenementModele();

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
            'id_evenement'   => $idEvenement,
            'note'           => $note,
            'commentaire'    => trim($commentaire),
            'date_avis'      => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Votre avis a été ajouté.');
    }

    public function show(int $id): string
    {
        return $this->page('evenements/show', 'Événement', 'evenements', ['id' => $id]);
    }
}
