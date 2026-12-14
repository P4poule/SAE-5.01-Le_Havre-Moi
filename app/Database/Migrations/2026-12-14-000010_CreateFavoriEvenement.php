<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFavoriEvenement extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_utilisateur' => [
                'type' => 'INTEGER',
            ],
            'id_evenement' => [
                'type' => 'INTEGER',
            ],
        ]);

        $this->forge->addPrimaryKey(['id_utilisateur', 'id_evenement']);

        $this->forge->addForeignKey(
            'id_utilisateur',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_evenement',
            'evenement',
            'id_evenement',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('favori_evenement');
    }

    public function down()
    {
        $this->forge->dropTable('favori_evenement');
    }
}
