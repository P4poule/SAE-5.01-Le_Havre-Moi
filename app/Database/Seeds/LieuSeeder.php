<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LieuSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'adresse' => 'Boulevard Clemenceau, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Plage',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
                'latitude' => 49.4972,
                'longitude' => 0.0998,
            ],
            [
                'adresse' => '2 Boulevard Clemenceau, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Les Docks',
                'acces_pmr' => true,
                'acces_handi_visuel' => true,
                'acces_handi_audio' => true,
                'latitude' => 49.4968,
                'longitude' => 0.101,
            ],
            [
                'adresse' => 'Espace Oscar Niemeyer, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Gaillard',
                'acces_pmr' => true,
                'acces_handi_visuel' => true,
                'acces_handi_audio' => true,
                'latitude' => 49.4909,
                'longitude' => 0.1078,
            ],
            [
                'adresse' => 'Rue du Fort, 76620 Le Havre',
                'acces_transport' => 'Bus ligne 3, arrêt Fort de Sainte-Adresse',
                'acces_pmr' => false,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
                'latitude' => 49.5005,
                'longitude' => 0.0926,
            ],
            [
                'adresse' => '130 Boulevard François 1er, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Saint-Joseph',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => true,
                'latitude' => 49.489,
                'longitude' => 0.1047,
            ],
            [
                'adresse' => 'Quai de la Réunion, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Les Docks',
                'acces_pmr' => true,
                'acces_handi_visuel' => true,
                'acces_handi_audio' => false,
                'latitude' => 49.4881,
                'longitude' => 0.1155,
            ],
        ];

        $this->db->table('lieu')->insertBatch($data);
    }
}
