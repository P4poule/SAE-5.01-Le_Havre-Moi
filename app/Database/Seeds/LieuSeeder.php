<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LieuSeeder extends Seeder
{
    /**
     * Lieux réels du Havre.
     * L’ordre fixe les id_lieu utilisés par ActiviteSeeder et EvenementSeeder.
     * Les indicateurs d’accessibilité sont indicatifs, non vérifiés auprès des lieux.
     */
    public function run()
    {
        $data = [
            [
                'adresse' => 'Promenade André Duroméa, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt La Plage',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '2 Boulevard Clemenceau, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Hôtel de Ville, puis environ 15 min à pied',
                'acces_pmr' => true,
                'acces_handi_visuel' => true,
                'acces_handi_audio' => true,
            ],
            [
                'adresse' => '8 Place Oscar Niemeyer, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Hôtel de Ville',
                'acces_pmr' => true,
                'acces_handi_visuel' => true,
                'acces_handi_audio' => true,
            ],
            [
                'adresse' => 'Rue du Fort, 76620 Le Havre',
                'acces_transport' => 'Bus, arrêt Jardins Suspendus',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '130 Boulevard François 1er, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Saint-Roch',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => 'Quai de la Réunion, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Gares, puis environ 10 min à pied',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '2 Place Oscar Niemeyer, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Hôtel de Ville',
                'acces_pmr' => true,
                'acces_handi_visuel' => true,
                'acces_handi_audio' => true,
            ],
            [
                'adresse' => 'Rue des Drapiers, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Hôtel de Ville, puis environ 10 min à pied',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '3 Quai de l’Île, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Hôtel de Ville, puis environ 12 min à pied',
                'acces_pmr' => false,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => 'Place du Vieux Marché, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Hôtel de Ville, puis environ 10 min à pied',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '1 Rue Jérôme Bellarmato, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Hôtel de Ville, puis environ 10 min à pied',
                'acces_pmr' => false,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => 'Place de l’Hôtel de Ville, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Hôtel de Ville',
                'acces_pmr' => false,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '70 Quai Frissard, 76600 Le Havre',
                'acces_transport' => 'Bus, arrêt Docks Vauban',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => 'Rue Marceau, 76600 Le Havre',
                'acces_transport' => 'Bus, arrêt Docks Vauban',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => 'Boulevard de Léningrad, 76610 Le Havre',
                'acces_transport' => 'Bus, arrêt Stade Océane',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '33 Rue du 329e Régiment d’Infanterie, 76620 Le Havre',
                'acces_transport' => null,
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => 'Square Saint-Roch, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Saint-Roch',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => 'Forêt de Montgeon, 76620 Le Havre',
                'acces_transport' => null,
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '23 Rue de l’Abbaye, 76600 Le Havre',
                'acces_transport' => 'Bus, arrêt Abbaye de Graville',
                'acces_pmr' => false,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => 'Jardin japonais, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Gares, puis environ 10 min à pied',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => 'Skatepark, Promenade André Duroméa, 76620 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt La Plage',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '3 Rue du Général Sarrail, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Gares, puis environ 5 min à pied',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '30 Rue Gabriel Péri, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Gares, puis environ 10 min à pied',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => 'Rue de l’Aviateur Guérin, 76600 Le Havre',
                'acces_transport' => 'Bus, arrêt Carré des Docks',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
            [
                'adresse' => '5 Rue du Guesclin, 76600 Le Havre',
                'acces_transport' => 'Tram A et B, arrêt Gares',
                'acces_pmr' => true,
                'acces_handi_visuel' => false,
                'acces_handi_audio' => false,
            ],
        ];

        $this->db->table('lieu')->insertBatch($data);
    }
}
