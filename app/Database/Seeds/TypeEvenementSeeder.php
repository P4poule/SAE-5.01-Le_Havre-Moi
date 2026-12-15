<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TypeEvenementSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'intitule_type' => 'Concert',
                'couleur' => '#E74C3C',
            ],
            [
                'intitule_type' => 'Exposition',
                'couleur' => '#9B59B6',
            ],
            [
                'intitule_type' => 'Festival',
                'couleur' => '#F39C12',
            ],
            [
                'intitule_type' => 'Marché',
                'couleur' => '#16A085',
            ],
        ];

        $this->db->table('type_evenement')->insertBatch($data);
    }
}
