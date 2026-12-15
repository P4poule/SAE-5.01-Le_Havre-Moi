<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AvisActiviteSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_utilisateur' => 2,
                'id_activite' => 1,
                'note' => 5,
                'commentaire' => 'Superbe collection, je recommande !',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-30 days')),
            ],
            [
                'id_utilisateur' => 3,
                'id_activite' => 1,
                'note' => 4,
                'commentaire' => 'Très belle visite, un peu d’attente à l’entrée.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-25 days')),
            ],
            [
                'id_utilisateur' => 4,
                'id_activite' => 1,
                'note' => 4,
                'commentaire' => 'Personnel très accueillant.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-20 days')),
            ],
            [
                'id_utilisateur' => 2,
                'id_activite' => 2,
                'note' => 5,
                'commentaire' => 'Rien de tel qu’une balade au bord de l’eau.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-28 days')),
            ],
            [
                'id_utilisateur' => 3,
                'id_activite' => 2,
                'note' => 3,
                'commentaire' => 'Agréable mais très venté.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-22 days')),
            ],
            [
                'id_utilisateur' => 4,
                'id_activite' => 3,
                'note' => 5,
                'commentaire' => 'Un des plus beaux points de vue de la ville.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-18 days')),
            ],
            [
                'id_utilisateur' => 2,
                'id_activite' => 4,
                'note' => 4,
                'commentaire' => null,
                'date_avis' => date('Y-m-d H:i:s', strtotime('-8 days')),
            ],
        ];

        $this->db->table('avis_activite')->insertBatch($data);
    }
}
