<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLieu extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_lieu' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'adresse' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'acces_transport' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'acces_pmr' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'acces_handi_visuel' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'acces_handi_audio' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'latitude' => [
                'type' => 'DECIMAL',
                'constraint' => '10,7',
                'null' => true,
            ],
            'longitude' => [
                'type' => 'DECIMAL',
                'constraint' => '10,7',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id_lieu');


        $this->forge->createTable('lieu');
    }

    public function down()
    {
        $this->forge->dropTable('lieu');
    }
}
