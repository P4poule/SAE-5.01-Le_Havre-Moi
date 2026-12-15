<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReponsesBonPlanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_post_bon_plan' => 1,
                'id_utilisateur' => 3,
                'date_reponse' => date('Y-m-d H:i:s', strtotime('-16 days')),
                'message' => 'Oui, il suffit de présenter une pièce d’identité.',
            ],
            [
                'id_post_bon_plan' => 2,
                'id_utilisateur' => 4,
                'date_reponse' => date('Y-m-d H:i:s', strtotime('-11 days')),
                'message' => 'Testé la semaine dernière, ça fonctionne.',
            ],
        ];

        $this->db->table('reponses_bon_plan')->insertBatch($data);
    }
}
