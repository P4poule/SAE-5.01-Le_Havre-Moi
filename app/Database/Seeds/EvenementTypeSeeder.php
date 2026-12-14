<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EvenementTypeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_evenement' => 1,
                'id_type_evenement' => 1,
            ],
            [
                'id_evenement' => 2,
                'id_type_evenement' => 2,
            ],
            [
                'id_evenement' => 3,
                'id_type_evenement' => 3,
            ],
            [
                'id_evenement' => 4,
                'id_type_evenement' => 4,
            ],
            [
                'id_evenement' => 5,
                'id_type_evenement' => 1,
            ],
        ];

        $this->db->table('evenement_type')->insertBatch($data);
    }
}
