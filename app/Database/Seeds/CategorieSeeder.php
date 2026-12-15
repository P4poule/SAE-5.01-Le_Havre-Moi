<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'intitule_categorie' => 'Culture',
                'icone_categ' => 'bi-bank',
                'couleur' => '#8E44AD',
            ],
            [
                'intitule_categorie' => 'Sport',
                'icone_categ' => 'bi-bicycle',
                'couleur' => '#E67E22',
            ],
            [
                'intitule_categorie' => 'Nature',
                'icone_categ' => 'bi-tree',
                'couleur' => '#27AE60',
            ],
            [
                'intitule_categorie' => 'Sortie',
                'icone_categ' => 'bi-tree',
                'couleur' => '#27AE60',
            ],
            [
                'intitule_categorie' => 'Restauration',
                'icone_categ' => 'bi-cup-hot',
                'couleur' => '#C0392B',
            ],
            [
                'intitule_categorie' => 'Rencontres',
                'icone_categ' => 'bi-people',
                'couleur' => '#2980B9',
            ],
        ];

        $this->db->table('categorie')->insertBatch($data);
    }
}
