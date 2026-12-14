<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BonPlanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'utilisateur_propose' => 2,
                'nom_bon_plan' => 'Entrée gratuite au MuMa le 1er dimanche du mois',
                'lien' => 'https://example.com/muma-gratuit',
                'ancien_prix' => 7.0,
                'nouveau_prix' => 0.0,
                'description' => 'Le musée est gratuit tous les premiers dimanches du mois.',
                'abonnement_duree' => null,
                'statut' => 'valide',
                'date_proposition' => date('Y-m-d H:i:s', strtotime('-40 days')),
                'motif_refus' => null,
            ],
            [
                'utilisateur_propose' => 3,
                'nom_bon_plan' => 'Pass Volcan jeunes -25 ans',
                'lien' => 'https://example.com/pass-volcan',
                'ancien_prix' => 12.0,
                'nouveau_prix' => 8.0,
                'description' => 'Tarif réduit sur toute la saison pour les moins de 25 ans.',
                'abonnement_duree' => '12 mois',
                'statut' => 'valide',
                'date_proposition' => date('Y-m-d H:i:s', strtotime('-35 days')),
                'motif_refus' => null,
            ],
            [
                'utilisateur_propose' => 4,
                'nom_bon_plan' => 'Location de kayak à prix réduit',
                'lien' => 'https://example.com/kayak',
                'ancien_prix' => 20.0,
                'nouveau_prix' => 15.0,
                'description' => 'Une heure de kayak en baie du Havre.',
                'abonnement_duree' => null,
                'statut' => 'valide',
                'date_proposition' => date('Y-m-d H:i:s', strtotime('-25 days')),
                'motif_refus' => null,
            ],
            [
                'utilisateur_propose' => 3,
                'nom_bon_plan' => 'Séance de cinéma à 4 €',
                'lien' => 'https://example.com/cine',
                'ancien_prix' => 9.5,
                'nouveau_prix' => 4.0,
                'description' => 'Tarif du mardi dans les cinémas partenaires.',
                'abonnement_duree' => null,
                'statut' => 'en_attente',
                'date_proposition' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'motif_refus' => null,
            ],
            [
                'utilisateur_propose' => 6,
                'nom_bon_plan' => 'Gagnez de l’argent facilement !',
                'lien' => 'https://example.com/arnaque',
                'ancien_prix' => null,
                'nouveau_prix' => null,
                'description' => 'Offre sans rapport avec la ville.',
                'abonnement_duree' => null,
                'statut' => 'refuse',
                'date_proposition' => date('Y-m-d H:i:s', strtotime('-14 days')),
                'motif_refus' => 'Contenu publicitaire hors sujet.',
            ],
        ];

        $this->db->table('bon_plan')->insertBatch($data);
    }
}
