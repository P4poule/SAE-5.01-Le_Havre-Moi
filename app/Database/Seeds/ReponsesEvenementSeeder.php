<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReponsesEvenementSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_post_evenement' => 1,
                'id_utilisateur' => 3,
                'date_reponse' => date('Y-m-d H:i:s', strtotime('-7 days')),
                'message' => 'Je suis partant, j’ai deux places.',
            ],
            [
                'id_post_evenement' => 1,
                'id_utilisateur' => 2,
                'date_reponse' => date('Y-m-d H:i:s', strtotime('-7 days')),
                'message' => 'Moi aussi, je passe par Montivilliers.',
            ],
            [
                'id_post_evenement' => 2,
                'id_utilisateur' => 4,
                'date_reponse' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'message' => 'Pas du tout d’accord, c’était très bien organisé.',
            ],
        ];

        $this->db->table('reponses_evenement')->insertBatch($data);
    }
}
