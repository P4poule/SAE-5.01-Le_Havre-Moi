<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEvenementType extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_evenement' => [
                'type' => 'INTEGER',
            ],
            'id_type_evenement' => [
                'type' => 'INTEGER',
            ],
        ]);

        $this->forge->addPrimaryKey(['id_evenement', 'id_type_evenement']);

        $this->forge->addForeignKey(
            'id_evenement',
            'evenement',
            'id_evenement',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_type_evenement',
            'type_evenement',
            'id_type_evenement',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('evenement_type');
    }

    public function down()
    {
        $this->forge->dropTable('evenement_type');
    }
}
