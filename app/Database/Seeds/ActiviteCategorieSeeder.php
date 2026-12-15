<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ActiviteCategorieSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [   
                'id_activite' => 1,
                'intitule_categorie' => 'Culture',
            ],
            [
                'id_activite' => 1,
                'intitule_categorie' => 'Sport',
            ],
            [
                'id_activite' => 1,
                'intitule_categorie' => 'Nature',
            ],
            [
                'id_activite' => 1,
                'intitule_categorie' => 'Restauration',
            ],
            [
                'id_activite' => 1,
                'intitule_categorie' => 'Sortie',
            ],
            [
                'id_activite' => 1,
                'intitule_categorie' => 'Rencontres',
            ],
        ];

        $this->db->table('activite_categorie')->insertBatch($data);
    }
}
