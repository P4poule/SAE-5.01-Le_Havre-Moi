<?php

use App\Services\GeocodageService;
use CodeIgniter\HTTP\URI;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\Mock\MockCURLRequest;
use Config\App;

/**
 * @internal
 */
final class GeocodageServiceTest extends CIUnitTestCase
{
    public function testRenvoieLesCoordonneesDuPremierResultatPhoton(): void
    {
        $client = $this->client();
        $client->setOutput(json_encode([
            'features' => [
                ['geometry' => ['coordinates' => ['0.1077', '49.4938']]],
            ],
        ], JSON_THROW_ON_ERROR));

        $resultat = (new GeocodageService($client))->coordonnees('2 rue de Paris, Le Havre');

        $this->assertSame([
            'latitude'  => 49.4938,
            'longitude' => 0.1077,
        ], $resultat);
    }

    public function testRenvoieNullQuandLAdresseEstIntrouvable(): void
    {
        $client = $this->client();
        $client->setOutput('{"features":[]}');

        $resultat = (new GeocodageService($client))->coordonnees('Adresse inexistante');

        $this->assertNull($resultat);
    }

    public function testLimiteLaRechercheAuxEnvironsDuHavre(): void
    {
        $client = $this->client();
        $client->setOutput('{"features":[]}');

        (new GeocodageService($client))->coordonnees('12 rue de Paris');

        $this->assertStringContainsString('bbox=0.04%2C49.45%2C0.25%2C49.57', $client->curl_options[CURLOPT_URL]);
    }

    private function client(): MockCURLRequest
    {
        return new MockCURLRequest(config(App::class), new URI('https://photon.komoot.io'));
    }
}
