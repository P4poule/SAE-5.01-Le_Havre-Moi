<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTypeEvenement extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_type_evenement' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'intitule_type' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'couleur' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id_type_evenement');


        $this->forge->createTable('type_evenement');
    }

    public function down()
    {
        $this->forge->dropTable('type_evenement');
    }
}
