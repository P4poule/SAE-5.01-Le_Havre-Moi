<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PostEvenementSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_evenement_concerne' => 1,
                'id_utilisateur_createur' => 4,
                'date_creation' => date('Y-m-d H:i:s', strtotime('-8 days')),
                'titre' => 'Covoiturage',
                'message' => 'Quelqu’un souhaite faire du covoiturage depuis Montivilliers ?',
            ],
            [
                'id_evenement_concerne' => 3,
                'id_utilisateur_createur' => 5,
                'date_creation' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'titre' => 'Trop de bruit',
                'message' => 'Je trouve l’organisation désastreuse.',
            ],
        ];

        $this->db->table('post_evenement')->insertBatch($data);
    }
}
