<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateActiviteCategorie extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_activite' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'intitule_categorie' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
        ]);

        $this->forge->addPrimaryKey(['id_activite', 'intitule_categorie']);

        $this->forge->addForeignKey(
            'id_activite',
            'activite',
            'id_activite',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'intitule_categorie',
            'categorie',
            'intitule_categorie',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('activite_categorie');
    }

    public function down()
    {
        $this->forge->dropTable('activite_categorie');
    }
}
