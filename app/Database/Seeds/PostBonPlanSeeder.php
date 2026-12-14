<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PostBonPlanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_bon_plan_concerne' => 1,
                'id_utilisateur_createur' => 4,
                'date_creation' => date('Y-m-d H:i:s', strtotime('-17 days')),
                'titre' => 'Valable pour tous ?',
                'message' => 'L’offre est-elle valable pour les non-résidents ?',
            ],
            [
                'id_bon_plan_concerne' => 2,
                'id_utilisateur_createur' => 2,
                'date_creation' => date('Y-m-d H:i:s', strtotime('-12 days')),
                'titre' => 'Toujours d’actualité ?',
                'message' => 'Quelqu’un a-t-il testé cette offre récemment ?',
            ],
        ];

        $this->db->table('post_bon_plan')->insertBatch($data);
    }
}
