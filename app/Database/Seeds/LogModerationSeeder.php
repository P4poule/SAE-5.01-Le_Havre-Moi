<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LogModerationSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_utilisateur' => 6,
                'id_utilisateur_mod' => 1,
                'date_debut' => date('Y-m-d H:i:s', strtotime('-13 days')),
                'duree' => null,
                'mesure' => 'bannissement',
            ],
            [
                'id_utilisateur' => 5,
                'id_utilisateur_mod' => 1,
                'date_debut' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'duree' => 7,
                'mesure' => 'suspension',
            ],
        ];

        $this->db->table('log_moderation')->insertBatch($data);
    }
}
