<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AvisBonPlanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_utilisateur' => 3,
                'id_bon_plan' => 1,
                'note' => 5,
                'commentaire' => 'Très pratique, merci pour l’info.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-20 days')),
            ],
            [
                'id_utilisateur' => 4,
                'id_bon_plan' => 1,
                'note' => 4,
                'commentaire' => null,
                'date_avis' => date('Y-m-d H:i:s', strtotime('-18 days')),
            ],
            [
                'id_utilisateur' => 2,
                'id_bon_plan' => 2,
                'note' => 3,
                'commentaire' => 'Réduction correcte.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-15 days')),
            ],
            [
                'id_utilisateur' => 4,
                'id_bon_plan' => 3,
                'note' => 5,
                'commentaire' => 'Excellent rapport qualité-prix.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-10 days')),
            ],
        ];

        $this->db->table('avis_bon_plan')->insertBatch($data);
    }
}
