<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FavoriActiviteSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_utilisateur' => 2,
                'id_activite' => 1,
            ],
            [
                'id_utilisateur' => 2,
                'id_activite' => 3,
            ],
            [
                'id_utilisateur' => 3,
                'id_activite' => 1,
            ],
            [
                'id_utilisateur' => 3,
                'id_activite' => 2,
            ],
            [
                'id_utilisateur' => 4,
                'id_activite' => 2,
            ],
            [
                'id_utilisateur' => 4,
                'id_activite' => 4,
            ],
            [
                'id_utilisateur' => 5,
                'id_activite' => 5,
            ],
        ];

        $this->db->table('favori_activite')->insertBatch($data);
    }
}
