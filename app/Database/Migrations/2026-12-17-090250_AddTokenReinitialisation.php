<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTokenReinitialisation extends Migration
{
    public function up()
    {
        $this->forge->addColumn('utilisateur', [
            'token_reinitialisation' => [
                'type' => 'VARCHAR',
                'constraint' => 64,
                'null' => true,
            ],
            'date_expiration_reinitialisation' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('utilisateur', [
            'token_reinitialisation',
            'date_expiration_reinitialisation',
        ]);
    }
}
