<?php

namespace App\Services;

use CodeIgniter\HTTP\CURLRequest;
use JsonException;
use RuntimeException;

/**
 * Convertit une adresse française en coordonnées via Nominatim.
 */
class GeocodageService
{
    private const URL_NOMINATIM = 'https://nominatim.openstreetmap.org/search';

    public function __construct(private readonly CURLRequest $client)
    {
    }

    /**
     * @return array{latitude: float, longitude: float}|null
     */
    public function coordonnees(string $adresse): ?array
    {
        $reponse = $this->client->get(self::URL_NOMINATIM, [
            'query' => [
                'q'              => $adresse,
                'format'         => 'jsonv2',
                'limit'          => 1,
                'countrycodes'   => 'fr',
                'addressdetails' => 0,
            ],
            'headers' => [
                'User-Agent' => 'LeHavreMoi/1.0 (backend geocoding)',
            ],
            'timeout' => 5,
        ]);

        if ($reponse->getStatusCode() !== 200) {
            throw new RuntimeException('Le service de géocodage est indisponible.');
        }

        try {
            $resultats = json_decode($reponse->getBody(), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('Réponse invalide du service de géocodage.', 0, $exception);
        }

        if (!is_array($resultats) || $resultats === []) {
            return null;
        }

        $resultat = $resultats[0] ?? null;
        if (!is_array($resultat)
            || !is_numeric($resultat['lat'] ?? null)
            || !is_numeric($resultat['lon'] ?? null)
        ) {
            throw new RuntimeException('Coordonnées invalides retournées par le service.');
        }

        $latitude = (float) $resultat['lat'];
        $longitude = (float) $resultat['lon'];
        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            throw new RuntimeException('Coordonnées hors limites retournées par le service.');
        }

        return [
            'latitude'  => $latitude,
            'longitude' => $longitude,
        ];
    }
}
