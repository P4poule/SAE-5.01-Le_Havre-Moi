<?php

namespace App\Controllers;

use App\Models\EvenementModele;
use App\Models\FavoriEvenementModele;
use App\Services\CatalogueService;
use App\Services\GeocodageService;
use App\Models\AvisEvenementModele;
use App\Traits\GestionAvis;
use DateTimeImmutable;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;
use Throwable;

/**
 * Événements étudiants du Havre : liste et fiche détaillée.
 */
class Evenements extends BaseController
{
    use GestionAvis;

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

    /**
     * Liste : /evenements?periode=semaine|mois|gratuits (à venir par défaut) ou ?jour=2026-12-24.
     * ?mois=2026-12 choisit le mois affiché dans le calendrier.
     */
    public function index(): string
    {
        $parametres = (array) $this->request->getGet();
        $ids = array_map('intval', array_column($this->recupererCatalogue($parametres), 'id_evenement'));
        $catalogue = (new EvenementModele())->pourCatalogue($ids);

        $aujourdhui = new DateTimeImmutable('today');
        $jour = $this->lireDate($parametres['jour'] ?? null, 'Y-m-d');
        $mois = $this->lireDate($parametres['mois'] ?? null, 'Y-m') ?? ($jour ?? $aujourdhui)->modify('first day of this month');
        $periode = $parametres['periode'] ?? null;
        if ($jour !== null) {
            $periode = null;
        } elseif (! in_array($periode, ['semaine', 'mois', 'gratuits'], true)) {
            $periode = 'avenir';
        }

        $evenements = match ($periode) {
            null      => $this->entre($catalogue, $jour, $jour->modify('+1 day')),
            'semaine' => $this->entre($catalogue, $aujourdhui, $aujourdhui->modify('next monday')),
            'mois'    => $this->entre($catalogue, $aujourdhui, $aujourdhui->modify('first day of next month')),
            default   => $this->entre($catalogue, $aujourdhui),
        };
        if ($periode === 'gratuits') {
            $evenements = array_filter($evenements, static fn (array $e): bool => $e['tarif'] === 'Gratuit');
        }

        // Jours du mois affiché où a lieu au moins un événement
        $joursEvenements = [];
        for ($j = $mois; $j->format('Y-m') === $mois->format('Y-m'); $j = $j->modify('+1 day')) {
            if ($this->entre($catalogue, $j, $j->modify('+1 day')) !== []) {
                $joursEvenements[] = $j->format('Y-m-d');
            }
        }

        return $this->page('evenements/index', 'Événements', 'evenements', [
            'evenements'      => $evenements,
            'periode'         => $periode,
            'jour'            => $jour,
            'mois'            => $mois,
            'joursEvenements' => $joursEvenements,
            'idsFavoris'      => $this->idsFavoris(new FavoriEvenementModele(), 'id_evenement'),
        ]);
    }

    /** Date d'un paramètre d'URL, ou null si elle est absente ou invalide. */
    private function lireDate(mixed $valeur, string $format): ?DateTimeImmutable
    {
        $date = is_string($valeur) && ! str_contains($valeur, "\0")
            ? DateTimeImmutable::createFromFormat('!' . $format, $valeur)
            : false;

        return $date !== false && $date->format($format) === $valeur ? $date : null;
    }

    /** Événements ayant lieu entre $debut (inclus) et $fin (exclue, sans limite si null) ; ceux sans date sont ignorés si $fin est donnée. */
    private function entre(array $evenements, DateTimeImmutable $debut, ?DateTimeImmutable $fin = null): array
    {
        return array_values(array_filter($evenements, static function (array $e) use ($debut, $fin): bool {
            if ($e['date_debut'] === null) {
                return $fin === null;
            }

            return new DateTimeImmutable($e['date_fin'] ?? $e['date_debut']) >= $debut
                && ($fin === null || new DateTimeImmutable($e['date_debut']) < $fin);
        }));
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

    public function ajoutCommentaire(int $id)
    {
        return $this->publierAvis(new AvisEvenementModele(), 'id_evenement', $id);
    }

    public function supprimerCommentaire(int $id, int $idAvis)
    {
        return $this->supprimerAvis(new AvisEvenementModele(), 'id_evenement', $id, $idAvis);
    }

    public function show(int $id): string
    {
        $evenement = (new EvenementModele())->fiche($id);

        if ($evenement === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Événement introuvable.');
        }

        return $this->page('evenements/show', $evenement['nom'], 'evenements', ['evenement' => $evenement]
            + $this->donneesAvis(new AvisEvenementModele(), new FavoriEvenementModele(), 'id_evenement', $id));
    }
}
