<?php

namespace App\Services;

use CodeIgniter\HTTP\CURLRequest;
use JsonException;
use RuntimeException;

/**
 * Convertit une adresse du Havre ou de ses environs en coordonnées via Photon.
 */
class GeocodageService
{
    private const URL_PHOTON = 'https://photon.komoot.io/api/';

    /** Zone de recherche (agglomération du Havre) : longitude min, latitude min, longitude max, latitude max. */
    private const ZONE = [0.04, 49.45, 0.25, 49.57];

    public function __construct(private readonly CURLRequest $client)
    {
    }

    /**
     * @return array{latitude: float, longitude: float}|null
     */
    public function coordonnees(string $adresse): ?array
    {
        $reponse = $this->client->get(self::URL_PHOTON, [
            'query' => [
                'q'              => $adresse,
                'limit'          => 1,
                'lang'           => 'fr',
                'bbox'           => implode(',', self::ZONE),
            ],
            'headers' => [
                'User-Agent' => 'LeHavreMoi/1.0',
            ],
            'timeout' => 5,
        ]);

        if ($reponse->getStatusCode() !== 200) {
            throw new RuntimeException('Le service Photon est indisponible.');
        }

        try {
            $resultats = json_decode($reponse->getBody(), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('Réponse invalide du service Photon.', 0, $exception);
        }

        $features = $resultats['features'] ?? null;
        if (!is_array($features) || $features === []) {
            return null;
        }

        $coordonnees = $features[0]['geometry']['coordinates'] ?? null;
        if (!is_array($coordonnees)
            || !is_numeric($coordonnees[0] ?? null)
            || !is_numeric($coordonnees[1] ?? null)
        ) {
            throw new RuntimeException('Coordonnées invalides retournées par Photon.');
        }

        $longitude = (float) $coordonnees[0];
        $latitude = (float) $coordonnees[1];
        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            throw new RuntimeException('Coordonnées hors limites retournées par Photon.');
        }

        return [
            'latitude'  => $latitude,
            'longitude' => $longitude,
        ];
    }
}
