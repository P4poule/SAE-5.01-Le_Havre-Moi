<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FavoriEvenementSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_utilisateur' => 2,
                'id_evenement' => 1,
            ],
            [
                'id_utilisateur' => 3,
                'id_evenement' => 1,
            ],
            [
                'id_utilisateur' => 3,
                'id_evenement' => 3,
            ],
            [
                'id_utilisateur' => 4,
                'id_evenement' => 4,
            ],
            [
                'id_utilisateur' => 5,
                'id_evenement' => 2,
            ],
        ];

        $this->db->table('favori_evenement')->insertBatch($data);
    }
}
