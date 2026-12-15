<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_utilisateur' => 3,
                'id_admin_reponse' => 1,
                'titre' => 'Question sur les horaires',
                'nom' => 'Lucas Martin',
                'message' => 'Les horaires du MuMa sont-ils à jour ?',
                'date_contact' => date('Y-m-d H:i:s', strtotime('-10 days')),
                'statut' => 'valide',
                'date_reponse' => date('Y-m-d H:i:s', strtotime('-9 days')),
            ],
            [
                'id_utilisateur' => 4,
                'id_admin_reponse' => null,
                'titre' => 'Proposition de partenariat',
                'nom' => 'Emma Leroy',
                'message' => 'Je représente une association et souhaite référencer nos sorties.',
                'date_contact' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'statut' => 'en_attente',
                'date_reponse' => null,
            ],
            [
                'id_utilisateur' => 2,
                'id_admin_reponse' => 1,
                'titre' => 'Suppression de mon avis',
                'nom' => 'Camille Dupont',
                'message' => 'Pouvez-vous supprimer mon avis sur le kayak ?',
                'date_contact' => date('Y-m-d H:i:s', strtotime('-6 days')),
                'statut' => 'refuse',
                'date_reponse' => date('Y-m-d H:i:s', strtotime('-5 days')),
            ],
        ];

        $this->db->table('contact')->insertBatch($data);
    }
}
