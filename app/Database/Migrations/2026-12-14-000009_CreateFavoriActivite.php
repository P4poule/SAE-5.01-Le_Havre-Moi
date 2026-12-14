<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFavoriActivite extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_utilisateur' => [
                'type' => 'INTEGER',
            ],
            'id_activite' => [
                'type' => 'INTEGER',
            ],
        ]);

        $this->forge->addPrimaryKey(['id_utilisateur', 'id_activite']);

        $this->forge->addForeignKey(
            'id_utilisateur',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_activite',
            'activite',
            'id_activite',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('favori_activite');
    }

    public function down()
    {
        $this->forge->dropTable('favori_activite');
    }
}
