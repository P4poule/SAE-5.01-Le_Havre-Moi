<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ActiviteCategorieSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'intitule_categorie' => 'Culture',
            ],
            [
                'intitule_categorie' => 'Sport',
            ],
            [
                'intitule_categorie' => 'Nature',
            ],
            [
                'intitule_categorie' => 'Restauration',
            ],
            [
                'intitule_categorie' => 'Sorties',
            ],
            [
                'intitule_categorie' => 'Rencontres',
            ],
        ];

        $this->db->table('activite_categorie')->insertBatch($data);
    }
}
