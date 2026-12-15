<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PostActiviteSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_activite_concernee' => 1,
                'id_utilisateur_createur' => 3,
                'date_creation' => date('Y-m-d H:i:s', strtotime('-24 days')),
                'titre' => 'Visites guidées ?',
                'message' => 'Y a-t-il des visites guidées le week-end ?',
            ],
            [
                'id_activite_concernee' => 2,
                'id_utilisateur_createur' => 2,
                'date_creation' => date('Y-m-d H:i:s', strtotime('-26 days')),
                'titre' => 'Marée basse conseillée',
                'message' => 'Pensez à vérifier les horaires de marée avant d’y aller.',
            ],
            [
                'id_activite_concernee' => 2,
                'id_utilisateur_createur' => 6,
                'date_creation' => date('Y-m-d H:i:s', strtotime('-15 days')),
                'titre' => 'Gagnez de l’argent !',
                'message' => 'Cliquez sur mon lien pour gagner de l’argent.',
            ],
        ];

        $this->db->table('post_activite')->insertBatch($data);
    }
}
