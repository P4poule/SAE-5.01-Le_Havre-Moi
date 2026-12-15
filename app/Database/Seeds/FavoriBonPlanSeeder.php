<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FavoriBonPlanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_utilisateur' => 2,
                'id_bon_plan' => 2,
            ],
            [
                'id_utilisateur' => 3,
                'id_bon_plan' => 1,
            ],
            [
                'id_utilisateur' => 4,
                'id_bon_plan' => 1,
            ],
            [
                'id_utilisateur' => 4,
                'id_bon_plan' => 3,
            ],
            [
                'id_utilisateur' => 5,
                'id_bon_plan' => 2,
            ],
        ];

        $this->db->table('favori_bon_plan')->insertBatch($data);
    }
}
