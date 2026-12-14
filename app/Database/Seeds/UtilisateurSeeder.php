<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UtilisateurSeeder extends Seeder
{
    public function run()
    {
        // Mot de passe de tous les comptes de test : password123
        $hash = password_hash('password123', PASSWORD_DEFAULT);

        $data = [
            [
                'nom' => 'Admin Havre',
                'mail' => 'admin@lehavreetmoi.fr',
                'hash_mdp' => $hash,
                'niv_autor' => 'administrateur',
                'statut' => 'actif',
                'token_verification' => null,
                'date_expiration_token' => null,
                'date_inscription' => date('Y-m-d H:i:s', strtotime('-120 days')),
            ],
            [
                'nom' => 'Camille Dupont',
                'mail' => 'camille@example.com',
                'hash_mdp' => $hash,
                'niv_autor' => 'utilisateur',
                'statut' => 'actif',
                'token_verification' => null,
                'date_expiration_token' => null,
                'date_inscription' => date('Y-m-d H:i:s', strtotime('-90 days')),
            ],
            [
                'nom' => 'Lucas Martin',
                'mail' => 'lucas@example.com',
                'hash_mdp' => $hash,
                'niv_autor' => 'utilisateur',
                'statut' => 'actif',
                'token_verification' => null,
                'date_expiration_token' => null,
                'date_inscription' => date('Y-m-d H:i:s', strtotime('-60 days')),
            ],
            [
                'nom' => 'Emma Leroy',
                'mail' => 'emma@example.com',
                'hash_mdp' => $hash,
                'niv_autor' => 'utilisateur',
                'statut' => 'actif',
                'token_verification' => null,
                'date_expiration_token' => null,
                'date_inscription' => date('Y-m-d H:i:s', strtotime('-30 days')),
            ],
            [
                'nom' => 'Hugo Bernard',
                'mail' => 'hugo@example.com',
                'hash_mdp' => $hash,
                'niv_autor' => 'utilisateur',
                'statut' => 'suspendu',
                'token_verification' => null,
                'date_expiration_token' => null,
                'date_inscription' => date('Y-m-d H:i:s', strtotime('-20 days')),
            ],
            [
                'nom' => 'Spammeur',
                'mail' => 'spam@example.com',
                'hash_mdp' => $hash,
                'niv_autor' => 'utilisateur',
                'statut' => 'banni',
                'token_verification' => null,
                'date_expiration_token' => null,
                'date_inscription' => date('Y-m-d H:i:s', strtotime('-15 days')),
            ],
            [
                'nom' => 'Nouveau Compte',
                'mail' => 'nouveau@example.com',
                'hash_mdp' => $hash,
                'niv_autor' => 'utilisateur',
                'statut' => 'actif',
                'token_verification' => bin2hex(random_bytes(16)),
                'date_expiration_token' => date('Y-m-d H:i:s', strtotime('+1 day')),
                'date_inscription' => date('Y-m-d H:i:s', strtotime('-1 hour')),
            ],
        ];

        $this->db->table('utilisateur')->insertBatch($data);
    }
}
