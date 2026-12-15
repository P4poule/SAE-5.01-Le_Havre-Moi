<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AvisEvenementSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_utilisateur' => 2,
                'id_evenement' => 1,
                'note' => 5,
                'commentaire' => 'Concert magnifique.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-5 days')),
            ],
            [
                'id_utilisateur' => 3,
                'id_evenement' => 1,
                'note' => 4,
                'commentaire' => 'Très bonne acoustique.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-5 days')),
            ],
            [
                'id_utilisateur' => 4,
                'id_evenement' => 2,
                'note' => 3,
                'commentaire' => 'Intéressant mais un peu court.',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-3 days')),
            ],
            [
                'id_utilisateur' => 2,
                'id_evenement' => 3,
                'note' => 5,
                'commentaire' => 'Une ambiance incroyable !',
                'date_avis' => date('Y-m-d H:i:s', strtotime('-2 days')),
            ],
        ];

        $this->db->table('avis_evenement')->insertBatch($data);
    }
}
