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
    public function testRenvoieLesCoordonneesDuPremierResultat(): void
    {
        $client = $this->client();
        $client->setOutput(json_encode([
            ['lat' => '49.4938', 'lon' => '0.1077'],
        ], JSON_THROW_ON_ERROR));

        $resultat = (new GeocodageService($client))->rechercher('2 rue de Paris, Le Havre');

        $this->assertSame([
            'latitude'  => 49.4938,
            'longitude' => 0.1077,
        ], $resultat);
    }

    public function testRenvoieNullQuandLAdresseEstIntrouvable(): void
    {
        $client = $this->client();
        $client->setOutput('[]');

        $resultat = (new GeocodageService($client))->rechercher('Adresse inexistante');

        $this->assertNull($resultat);
    }

    private function client(): MockCURLRequest
    {
        return new MockCURLRequest(config(App::class), new URI('https://nominatim.openstreetmap.org'));
    }
}
