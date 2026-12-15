<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReponsesActiviteSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_post_activite' => 1,
                'id_utilisateur' => 2,
                'date_reponse' => date('Y-m-d H:i:s', strtotime('-23 days')),
                'message' => 'Oui, tous les samedis à 15h.',
            ],
            [
                'id_post_activite' => 2,
                'id_utilisateur' => 5,
                'date_reponse' => date('Y-m-d H:i:s', strtotime('-25 days')),
                'message' => 'Vous ne savez pas de quoi vous parlez.',
            ],
            [
                'id_post_activite' => 2,
                'id_utilisateur' => 3,
                'date_reponse' => date('Y-m-d H:i:s', strtotime('-25 days')),
                'message' => 'Merci pour le conseil !',
            ],
        ];

        $this->db->table('reponses_activite')->insertBatch($data);
    }
}
