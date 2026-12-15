<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SignalementSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_utilisateur' => 2,
                'id_utilisateur_signale' => 6,
                'type_contenu' => 'post_activite',
                'id_contenu' => 3,
                'motif' => 'Message publicitaire indésirable.',
                'date_signalement' => date('Y-m-d H:i:s', strtotime('-14 days')),
                'est_traite' => true,
            ],
            [
                'id_utilisateur' => 3,
                'id_utilisateur_signale' => 5,
                'type_contenu' => 'reponse_activite',
                'id_contenu' => 2,
                'motif' => 'Propos agressifs.',
                'date_signalement' => date('Y-m-d H:i:s', strtotime('-19 days')),
                'est_traite' => true,
            ],
            [
                'id_utilisateur' => 4,
                'id_utilisateur_signale' => 5,
                'type_contenu' => 'post_evenement',
                'id_contenu' => 2,
                'motif' => 'Message inapproprié.',
                'date_signalement' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'est_traite' => false,
            ],
        ];

        $this->db->table('signalement')->insertBatch($data);
    }
}
