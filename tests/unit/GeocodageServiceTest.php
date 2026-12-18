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

    private function client(): MockCURLRequest
    {
        return new MockCURLRequest(config(App::class), new URI('https://photon.komoot.io'));
    }
}
