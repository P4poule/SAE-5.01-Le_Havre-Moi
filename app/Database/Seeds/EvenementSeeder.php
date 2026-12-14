<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EvenementSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_lieu' => 3,
                'utilisateur_propose' => 2,
                'nom' => 'Concert de l’orchestre du Havre',
                'prix' => 18.0,
                'description' => 'Soirée symphonique au Volcan.',
                'lien' => 'https://example.com/concert',
                'date_debut' => date('Y-m-d H:i:s', strtotime('+10 days 20:00')),
                'date_fin' => date('Y-m-d H:i:s', strtotime('+10 days 22:30')),
                'lien_image' => 'https://picsum.photos/seed/concert/600/400',
                'statut' => 'valide',
                'date_proposition' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'motif_refus' => null,
            ],
            [
                'id_lieu' => 2,
                'utilisateur_propose' => 3,
                'nom' => 'Exposition photo : le Havre d’hier à aujourd’hui',
                'prix' => 5.0,
                'description' => 'Photographies retraçant la reconstruction de la ville.',
                'lien' => 'https://example.com/expo',
                'date_debut' => date('Y-m-d H:i:s', strtotime('+3 days 10:00')),
                'date_fin' => date('Y-m-d H:i:s', strtotime('+40 days 18:00')),
                'lien_image' => 'https://picsum.photos/seed/expo/600/400',
                'statut' => 'valide',
                'date_proposition' => date('Y-m-d H:i:s', strtotime('-18 days')),
                'motif_refus' => null,
            ],
            [
                'id_lieu' => 6,
                'utilisateur_propose' => 4,
                'nom' => 'Fête de la mer',
                'prix' => 0.0,
                'description' => 'Animations, stands et démonstrations nautiques sur les quais.',
                'lien' => 'https://example.com/fete-mer',
                'date_debut' => date('Y-m-d H:i:s', strtotime('+20 days 10:00')),
                'date_fin' => date('Y-m-d H:i:s', strtotime('+22 days 19:00')),
                'lien_image' => 'https://picsum.photos/seed/fetemer/600/400',
                'statut' => 'valide',
                'date_proposition' => date('Y-m-d H:i:s', strtotime('-15 days')),
                'motif_refus' => null,
            ],
            [
                'id_lieu' => 6,
                'utilisateur_propose' => 2,
                'nom' => 'Marché de Noël des Docks',
                'prix' => 0.0,
                'description' => 'Chalets d’artisans et de produits locaux.',
                'lien' => null,
                'date_debut' => date('Y-m-d H:i:s', strtotime('+5 days 11:00')),
                'date_fin' => date('Y-m-d H:i:s', strtotime('+25 days 20:00')),
                'lien_image' => 'https://picsum.photos/seed/noel/600/400',
                'statut' => 'valide',
                'date_proposition' => date('Y-m-d H:i:s', strtotime('-10 days')),
                'motif_refus' => null,
            ],
            [
                'id_lieu' => 3,
                'utilisateur_propose' => 5,
                'nom' => 'Soirée rock improvisée',
                'prix' => 10.0,
                'description' => 'Concert proposé par un utilisateur, en attente de validation.',
                'lien' => null,
                'date_debut' => date('Y-m-d H:i:s', strtotime('+30 days 21:00')),
                'date_fin' => date('Y-m-d H:i:s', strtotime('+30 days 23:59')),
                'lien_image' => null,
                'statut' => 'en_attente',
                'date_proposition' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'motif_refus' => null,
            ],
        ];

        $this->db->table('evenement')->insertBatch($data);
    }
}
