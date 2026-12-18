<?php

namespace App\Controllers;

use App\Models\ActiviteModele;
use App\Models\FavoriActiviteModele;
use App\Services\CatalogueService;
use App\Services\GeocodageService;
use App\Models\AvisActiviteModele;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;
use Throwable;

/**
 * Catalogue des activités : liste filtrable (/activites?categorie=nature&prix=gratuit) et fiche détaillée.
 */
class Activites extends BaseController
{
    /** Géocode l'adresse d'une activité et renvoie les coordonnées en JSON. */
    public function coordonnees(int $id): ResponseInterface
    {
        $adresse = (new ActiviteModele())->adresse($id);
        if ($adresse === null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['message' => 'Adresse introuvable pour cette activité.']);
        }

        try {
            $coordonnees = (new GeocodageService(service('curlrequest')))->coordonnees($adresse);
        } catch (RuntimeException $exception) {
            log_message('error', 'Erreur de géocodage activité : ' . $exception->getMessage());

            return $this->response
                ->setStatusCode(502)
                ->setJSON(['message' => 'Impossible de géocoder cette adresse pour le moment.']);
        } catch (Throwable $exception) {
            log_message('error', 'Erreur inattendue de géocodage activité : ' . $exception->getMessage());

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
        $activite = (new ActiviteModele())->fiche($id);
        if ($activite === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Activité introuvable.');
        }

        return $this->page('activites/show', $activite['nom'], 'activites', ['activite' => $activite]);
    }
}
